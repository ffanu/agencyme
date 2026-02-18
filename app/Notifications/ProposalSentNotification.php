<?php

namespace App\Notifications;

use App\Models\Proposal;
use App\Support\Money;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ProposalSentNotification extends Notification
{
    use Queueable;

    public function __construct(private readonly Proposal $proposal)
    {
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
        $url = route('portal.proposals.show', $this->proposal->id);

        return (new MailMessage)
            ->subject('Proposal '.$this->proposal->number)
            ->greeting('Hello,')
            ->line('A new proposal is available for your review.')
            ->line('Proposal: '.$this->proposal->number)
            ->line('Total: '.Money::formatUsd((int) $this->proposal->total_cents))
            ->action('View Proposal', $url)
            ->line('If you have questions, reply to this email or open a ticket in the client portal.');
    }
}

