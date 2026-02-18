<?php

namespace Tests\Feature;

use App\Models\Deliverable;
use App\Models\DeliverableFile;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\Project;
use App\Models\Proposal;
use App\Models\RecurringInvoice;
use App\Models\Ticket;
use App\Models\TimeEntry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ModulesSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_module_pages_render(): void
    {
        Storage::fake('local');
        $this->seed();

        $admin = User::where('email', 'admin@demo.test')->firstOrFail();
        $this->actingAs($admin);

        $this->get('/admin')->assertOk();
        $this->get('/admin/clients')->assertOk();
        $this->get('/admin/projects')->assertOk();
        $this->get('/admin/tasks/board')->assertOk();
        $this->get('/admin/invoices')->assertOk();
        $this->get('/admin/proposals')->assertOk();
        $this->get('/admin/recurring-invoices')->assertOk();
        $this->get('/admin/time-entries')->assertOk();
        $this->get('/admin/expenses')->assertOk();
        $this->get('/admin/deliverables')->assertOk();
        $this->get('/admin/tickets')->assertOk();
        $this->get('/admin/reports')->assertOk();
        $this->get('/admin/activity')->assertOk();
        $this->get('/admin/settings')->assertOk();

        $this->get('/admin/projects/'.Project::firstOrFail()->id)->assertOk();
        $invoice = Invoice::firstOrFail();
        $this->get('/admin/invoices/'.$invoice->id)->assertOk();
        $this->get('/admin/invoices/'.$invoice->id.'/pdf')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        $proposal = Proposal::firstOrFail();
        $this->get('/admin/proposals/'.$proposal->id)->assertOk();
        $this->get('/admin/proposals/'.$proposal->id.'/pdf')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        $this->post('/admin/proposals/'.$proposal->id.'/convert-to-invoice')
            ->assertRedirect();
        $this->get('/admin/recurring-invoices/'.RecurringInvoice::firstOrFail()->id)->assertOk();
        $this->get('/admin/time-entries/'.TimeEntry::firstOrFail()->id)->assertOk();
        $this->get('/admin/expenses/'.Expense::firstOrFail()->id)->assertOk();
        $deliverable = Deliverable::firstOrFail();
        $this->get('/admin/deliverables/'.$deliverable->id)->assertOk();

        $pdfPath = 'private/deliverables/'.$deliverable->id.'/demo.pdf';
        Storage::put($pdfPath, "%PDF-1.4\n% Demo\n");
        $file = DeliverableFile::create([
            'deliverable_id' => $deliverable->id,
            'version' => 2,
            'uploaded_by_user_id' => $admin->id,
            'path' => $pdfPath,
            'original_name' => 'demo.pdf',
            'mime_type' => 'application/pdf',
            'size_bytes' => (int) Storage::size($pdfPath),
        ]);

        $this->get('/admin/deliverables/'.$deliverable->id.'/files/'.$file->id.'/preview')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        $this->get('/admin/tickets/'.Ticket::firstOrFail()->id)->assertOk();
    }

    public function test_portal_pages_render_for_client(): void
    {
        Storage::fake('local');
        $this->seed();

        $client = User::where('email', 'client@demo.test')->firstOrFail();
        $this->actingAs($client);

        $this->get('/portal')->assertOk();
        $this->get('/portal/projects')->assertOk();
        $this->get('/portal/projects/'.Project::where('client_id', $client->client_id)->firstOrFail()->id)->assertOk();

        $invoice = Invoice::where('client_id', $client->client_id)->firstOrFail();
        $this->get('/portal/invoices')->assertOk();
        $this->get('/portal/invoices/'.$invoice->id)->assertOk();
        $this->get('/portal/invoices/'.$invoice->id.'/pdf')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        $proposal = Proposal::where('client_id', $client->client_id)->firstOrFail();
        $this->get('/portal/proposals')->assertOk();
        $this->get('/portal/proposals/'.$proposal->id)->assertOk();
        $this->get('/portal/proposals/'.$proposal->id.'/pdf')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        $this->get('/portal/tickets')->assertOk();
        $this->get('/portal/tickets/create')->assertOk();
        $this->get('/portal/tickets/'.Ticket::where('client_id', $client->client_id)->firstOrFail()->id)->assertOk();

        $deliverable = Deliverable::whereHas('project', fn ($q) => $q->where('client_id', $client->client_id))->firstOrFail();
        $this->get('/portal/deliverables/'.$deliverable->id)->assertOk();

        $pdfPath = 'private/deliverables/'.$deliverable->id.'/portal-demo.pdf';
        Storage::put($pdfPath, "%PDF-1.4\n% Portal Demo\n");
        $file = DeliverableFile::create([
            'deliverable_id' => $deliverable->id,
            'version' => 2,
            'uploaded_by_user_id' => $client->id,
            'path' => $pdfPath,
            'original_name' => 'portal-demo.pdf',
            'mime_type' => 'application/pdf',
            'size_bytes' => (int) Storage::size($pdfPath),
        ]);

        $this->get('/portal/deliverables/'.$deliverable->id.'/files/'.$file->id.'/preview')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_portal_permissions_are_enforced(): void
    {
        Storage::fake('local');
        $this->seed();

        $limited = User::where('email', 'limited@demo.test')->firstOrFail();
        $this->actingAs($limited);

        $this->get('/portal')->assertOk();
        $this->get('/portal/projects')->assertOk();
        $this->get('/portal/invoices')->assertOk();

        $this->get('/portal/proposals')->assertForbidden();
        $this->get('/portal/tickets')->assertForbidden();
    }
}
