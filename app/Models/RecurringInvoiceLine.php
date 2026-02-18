<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RecurringInvoiceLine extends Model
{
    protected $fillable = [
        'recurring_invoice_id',
        'position',
        'description',
        'quantity',
        'unit_price_cents',
        'line_total_cents',
    ];

    public function recurringInvoice(): BelongsTo
    {
        return $this->belongsTo(RecurringInvoice::class);
    }
}
