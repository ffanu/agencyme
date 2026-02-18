<?php

namespace App\Notifications;

use App\Models\Ticket;
use App\Models\TicketMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class TicketMessageNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly Ticket $ticket,
        private readonly TicketMessage $message,
        private readonly string $audience, // 'client' | 'staff'
    ) {
    }

    /**
     * @param  mixed  $notifiable
     * @return array<int, string>
     */
    public function via($notifiable): array
    {
        return ['mail'];
    }

    /**
     * @param  mixed  $notifiable
     */
    public function toMail($notifiable): MailMessage
    {
        $url = $this->audience === 'client'
            ? route('portal.tickets.show', $this->ticket->id)
            : route('admin.tickets.show', $this->ticket->id);

        $preview = Str::limit(trim((string) $this->message->message), 180);

        return (new MailMessage)
            ->subject('Ticket reply: '.$this->ticket->subject)
            ->greeting('Hello,')
            ->line('There is a new reply on your ticket.')
            ->line('Ticket: '.$this->ticket->subject)
            ->line('Message: '.$preview)
            ->action('Open Ticket', $url);
    }
}

