<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RecurringInvoice extends Model
{
    protected $fillable = [
        'client_id',
        'project_id',
        'title',
        'status',
        'interval_unit',
        'interval_count',
        'next_run_date',
        'last_run_date',
        'due_days',
        'currency_code',
        'tax_cents',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'next_run_date' => 'date',
            'last_run_date' => 'date',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function lines(): HasMany
    {
        return $this->hasMany(RecurringInvoiceLine::class)->orderBy('position');
    }
}
