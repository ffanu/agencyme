<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Models\User;
use App\Notifications\TicketMessageNotification;
use App\Support\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Notification;

class TicketMessageController extends Controller
{
    public function store(Request $request, Ticket $ticket): RedirectResponse
    {
        $data = $request->validate([
            'message' => ['required', 'string'],
            'attachment' => ['nullable', 'file', 'max:10240'],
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

        $message = TicketMessage::create([
            'ticket_id' => $ticket->id,
            'user_id' => $request->user()->id,
            'message' => $data['message'],
            'attachment_path' => $attachmentPath,
            'attachment_name' => $attachmentName,
        ]);

        $ticket->update([
            'last_reply_at' => now(),
            'status' => $ticket->status === 'closed' ? 'closed' : 'pending',
        ]);

        ActivityLog::add('ticket.message_added', $ticket);

        $this->notifyClientTicketReply($ticket, $message);

        return redirect()
            ->route('admin.tickets.show', $ticket)
            ->with('success', 'Reply sent.');
    }

    public function download(Ticket $ticket, TicketMessage $ticketMessage)
    {
        if ((int) $ticketMessage->ticket_id !== (int) $ticket->id) {
            abort(404);
        }

        if (! $ticketMessage->attachment_path) {
            abort(404);
        }

        return Storage::download($ticketMessage->attachment_path, $ticketMessage->attachment_name ?: 'attachment');
    }

    private function notifyClientTicketReply(Ticket $ticket, TicketMessage $message): void
    {
        $users = User::query()
            ->where('role', 'client')
            ->where('client_id', $ticket->client_id)
            ->get()
            ->filter(fn (User $u): bool => $u->portalCan('tickets'));

        if ($users->isNotEmpty()) {
            Notification::send($users, new TicketMessageNotification($ticket, $message, 'client'));
            return;
        }

        $email = $ticket->client?->contact_email;
        if ($email) {
            Notification::route('mail', $email)->notify(new TicketMessageNotification($ticket, $message, 'client'));
        }
    }
}
