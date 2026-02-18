<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Deliverable;
use App\Models\DeliverableFile;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Project;
use App\Models\Proposal;
use App\Models\RecurringInvoice;
use App\Models\Task;
use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Models\TimeEntry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RoutesCrawlTest extends TestCase
{
    use RefreshDatabase;

    public function test_crawl_get_routes_with_seeded_data(): void
    {
        Storage::fake('local');
        $this->seed();

        $admin = User::where('email', 'admin@demo.test')->firstOrFail();
        $clientUser = User::where('email', 'client@demo.test')->firstOrFail();

        $client = Client::firstOrFail();
        $portalUserForClient = User::query()
            ->where('role', 'client')
            ->where('client_id', $client->id)
            ->orderBy('id')
            ->firstOrFail();

        $deliverable = Deliverable::firstOrFail();
        $previewableDeliverableFile = $this->createPreviewableDeliverableFile($deliverable, $admin);

        $ticket = Ticket::firstOrFail();
        $downloadableTicketMessage = $this->createDownloadableTicketMessage($ticket, $admin);

        $params = [
            'client' => $client->id,
            'project' => Project::firstOrFail()->id,
            'task' => Task::firstOrFail()->id,
            'invoice' => Invoice::firstOrFail()->id,
            'payment' => Payment::firstOrFail()->id,
            'proposal' => Proposal::firstOrFail()->id,
            'recurring_invoice' => RecurringInvoice::firstOrFail()->id,
            'time_entry' => TimeEntry::firstOrFail()->id,
            'expense' => Expense::firstOrFail()->id,
            'deliverable' => $deliverable->id,
            'deliverableFile' => $previewableDeliverableFile->id,
            'ticket' => $ticket->id,
            'ticketMessage' => $downloadableTicketMessage->id,
            'user' => $portalUserForClient->id,
            'token' => 'test-token',
        ];

        $routes = collect(Route::getRoutes())->filter(function ($route): bool {
            $methods = $route->methods();
            if (! in_array('GET', $methods, true) && ! in_array('HEAD', $methods, true)) {
                return false;
            }

            $action = (string) $route->getActionName();
            if ($action !== 'Closure' && ! str_starts_with($action, 'App\\')) {
                return false;
            }

            // Signed URL route; cannot be crawled without a valid signature.
            if ($route->getName() === 'verification.verify') {
                return false;
            }

            // Optional convenience route (only works when DEMO_MODE=true).
            if ($route->getName() === 'demo.login') {
                return false;
            }

            return true;
        });

        $guestUris = $routes
            ->pluck('uri')
            ->filter(fn (string $uri): bool => ! str_starts_with($uri, 'admin') && ! str_starts_with($uri, 'portal'))
            ->values();

        // Pass 1: guest routes (no auth). Allow redirects (e.g., /dashboard -> /login).
        $this->crawlUris($guestUris, null, $params);

        // Pass 2: admin routes (auth as admin).
        $adminUris = $routes
            ->pluck('uri')
            ->filter(fn (string $uri): bool => str_starts_with($uri, 'admin'))
            ->values();
        $this->crawlUris($adminUris, $admin, $params);

        // Pass 3: portal routes (auth as full-permission client).
        $portalUris = $routes
            ->pluck('uri')
            ->filter(fn (string $uri): bool => str_starts_with($uri, 'portal'))
            ->values();
        $this->crawlUris($portalUris, $clientUser, $params);

        // Extra sanity: /dashboard redirect target varies by role.
        Auth::logout();
        $this->get('/dashboard')->assertRedirect('/login');

        $this->actingAs($admin);
        $this->get('/dashboard')->assertRedirect('/admin');

        $this->actingAs($clientUser);
        $this->get('/dashboard')->assertRedirect('/portal');
    }

    /**
     * @param  \Illuminate\Support\Collection<int, string>  $uris
     * @param  array<string, int|string>  $params
     */
    private function crawlUris($uris, ?User $actor, array $params): void
    {
        if ($actor) {
            $this->actingAs($actor);
        } else {
            Auth::logout();
        }

        foreach ($uris as $uri) {
            $path = '/'.$this->fillUri((string) $uri, $params);

            // If we cannot bind params, skip (should not happen for our app routes).
            if (str_contains($path, '{')) {
                continue;
            }

            $response = $this->get($path);
            $code = $response->getStatusCode();

            $this->assertFalse(
                in_array($code, [401, 404, 500], true),
                "Unexpected {$code} for GET {$path}",
            );
        }
    }

    /**
     * Replace {param} placeholders in a URI using known seeded IDs.
     *
     * @param  array<string, int|string>  $params
     */
    private function fillUri(string $uri, array $params): string
    {
        return preg_replace_callback('/\\{([^}]+)\\}/', function (array $m) use ($params): string {
            $key = (string) $m[1];
            $value = $params[$key] ?? null;

            return $value === null ? $m[0] : (string) $value;
        }, $uri) ?? $uri;
    }

    private function createPreviewableDeliverableFile(Deliverable $deliverable, User $uploader): DeliverableFile
    {
        $pdfPath = 'private/deliverables/'.$deliverable->id.'/crawl-preview.pdf';
        Storage::put($pdfPath, "%PDF-1.4\n% Crawl\n");

        $nextVersion = ((int) DeliverableFile::query()
            ->where('deliverable_id', $deliverable->id)
            ->max('version')) + 1;

        return DeliverableFile::create([
            'deliverable_id' => $deliverable->id,
            'version' => $nextVersion,
            'uploaded_by_user_id' => $uploader->id,
            'path' => $pdfPath,
            'original_name' => 'crawl-preview.pdf',
            'mime_type' => 'application/pdf',
            'size_bytes' => (int) Storage::size($pdfPath),
        ]);
    }

    private function createDownloadableTicketMessage(Ticket $ticket, User $author): TicketMessage
    {
        $path = 'private/tickets/'.$ticket->id.'/crawl-attachment.txt';
        Storage::put($path, "Crawl attachment\n");

        return TicketMessage::create([
            'ticket_id' => $ticket->id,
            'user_id' => $author->id,
            'message' => 'Crawl attachment message.',
            'attachment_path' => $path,
            'attachment_name' => 'crawl-attachment.txt',
        ]);
    }
}
