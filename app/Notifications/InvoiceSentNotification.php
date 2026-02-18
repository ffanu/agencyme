<?php

namespace App\Notifications;

use App\Models\Invoice;
use App\Support\Money;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class InvoiceSentNotification extends Notification
{
    use Queueable;

    public function __construct(private readonly Invoice $invoice)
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
        $url = route('portal.invoices.show', $this->invoice->id);

        return (new MailMessage)
            ->subject('Invoice '.$this->invoice->number)
            ->greeting('Hello,')
            ->line('A new invoice is available in your client portal.')
            ->line('Invoice: '.$this->invoice->number)
            ->line('Due: '.($this->invoice->due_date?->toFormattedDateString() ?: 'N/A'))
            ->line('Total: '.Money::formatUsd((int) $this->invoice->total_cents))
            ->action('View Invoice', $url)
            ->line('Thank you.');
    }
}

