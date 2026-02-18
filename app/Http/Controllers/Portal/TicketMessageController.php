<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Models\User;
use App\Notifications\TicketMessageNotification;
use App\Support\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TicketMessageController extends Controller
{
    public function store(Request $request, string $ticket): RedirectResponse
    {
        $user = $request->user();

        $ticketModel = Ticket::query()
            ->where('client_id', $user->client_id)
            ->findOrFail($ticket);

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
                'private/tickets/'.$ticketModel->id,
                (string) Str::uuid().'_'.$safeName,
            );
        }

        $message = TicketMessage::create([
            'ticket_id' => $ticketModel->id,
            'user_id' => $user->id,
            'message' => $data['message'],
            'attachment_path' => $attachmentPath,
            'attachment_name' => $attachmentName,
        ]);

        $ticketModel->update([
            'last_reply_at' => now(),
            'status' => $ticketModel->status === 'closed' ? 'closed' : 'open',
        ]);

        ActivityLog::add('ticket.message_added', $ticketModel);

        $this->notifyStaffTicketReply($ticketModel, $message);

        return redirect()
            ->route('portal.tickets.show', $ticketModel)
            ->with('success', 'Reply sent.');
    }

    public function download(Request $request, string $ticket, string $ticketMessage)
    {
        $user = $request->user();

        $ticketModel = Ticket::query()
            ->where('client_id', $user->client_id)
            ->findOrFail($ticket);

        $message = TicketMessage::query()
            ->where('ticket_id', $ticketModel->id)
            ->findOrFail($ticketMessage);

        if (! $message->attachment_path) {
            abort(404);
        }

        return Storage::download($message->attachment_path, $message->attachment_name ?: 'attachment');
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
