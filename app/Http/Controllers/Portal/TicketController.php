<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Models\User;
use App\Notifications\TicketMessageNotification;
use App\Support\ActivityLog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TicketController extends Controller
{
    public function index(): View
    {
        $user = request()->user();

        return view('portal.tickets.index', [
            'tickets' => Ticket::with('project')
                ->where('client_id', $user->client_id)
                ->latest('last_reply_at')
                ->latest('id')
                ->paginate(15),
        ]);
    }

    public function create(): View
    {
        $user = request()->user();

        return view('portal.tickets.create', [
            'projects' => Project::query()
                ->where('client_id', $user->client_id)
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'project_id' => ['nullable', 'exists:projects,id'],
            'subject' => ['required', 'string', 'max:255'],
            'priority' => ['required', 'integer', 'min:1', 'max:3'],
            'message' => ['required', 'string'],
            'attachment' => ['nullable', 'file', 'max:10240'],
        ]);

        if (! empty($data['project_id'])) {
            $projectClientId = Project::whereKey($data['project_id'])->value('client_id');
            if ((int) $projectClientId !== (int) $user->client_id) {
                return back()
                    ->withErrors(['project_id' => 'Selected project does not belong to your account.'])
                    ->withInput();
            }
        }

        $ticket = DB::transaction(function () use ($data, $request, $user): Ticket {
            $ticket = Ticket::create([
                'client_id' => $user->client_id,
                'project_id' => $data['project_id'] ?? null,
                'created_by_user_id' => $user->id,
                'subject' => $data['subject'],
                'status' => 'open',
                'priority' => (int) $data['priority'],
                'last_reply_at' => now(),
            ]);

            $attachmentPath = null;
            $attachmentName = null;

            if ($request->hasFile('attachment')) {
                $file = $request->file('attachment');
                $attachmentName = $file->getClientOriginalName();
                $safeName = preg_replace('/[^A-Za-z0-9._-]/', '_', $attachmentName);

                $attachmentPath = $file->storeAs(
                    'private/tickets/'.$ticket->id,
                    (string) Str::uuid().'_'.$safeName,
                );
            }

            TicketMessage::create([
                'ticket_id' => $ticket->id,
                'user_id' => $user->id,
                'message' => $data['message'],
                'attachment_path' => $attachmentPath,
                'attachment_name' => $attachmentName,
            ]);

            return $ticket;
        });

        ActivityLog::add('ticket.created', $ticket);

        $message = TicketMessage::query()
            ->where('ticket_id', $ticket->id)
            ->latest('id')
            ->first();

        if ($message) {
            $this->notifyStaffTicketReply($ticket, $message);
        }

        return redirect()
            ->route('portal.tickets.show', $ticket)
            ->with('success', 'Ticket created.');
    }

    public function show(string $ticket): View
    {
        $user = request()->user();

        $ticketModel = Ticket::with(['project', 'messages.user'])
            ->where('client_id', $user->client_id)
            ->findOrFail($ticket);

        return view('portal.tickets.show', [
            'ticket' => $ticketModel,
        ]);
    }

    public function downloadAttachment(string $ticket, string $message)
    {
        $user = request()->user();

        $ticketModel = Ticket::query()
            ->where('client_id', $user->client_id)
            ->findOrFail($ticket);

        $msg = TicketMessage::query()
            ->where('ticket_id', $ticketModel->id)
            ->findOrFail($message);

        if (! $msg->attachment_path) {
            abort(404);
        }

        return Storage::download($msg->attachment_path, $msg->attachment_name ?: 'attachment');
    }

    private function notifyStaffTicketReply(Ticket $ticket, TicketMessage $message): void
    {
        $users = User::query()
            ->whereIn('role', ['admin', 'staff'])
            ->get();

        if ($users->isNotEmpty()) {
            Notification::send($users, new TicketMessageNotification($ticket, $message, 'staff'));
        }
    }
}
