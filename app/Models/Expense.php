<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Expense extends Model
{
    protected $fillable = [
        'project_id',
        'created_by_user_id',
        'expense_date',
        'description',
        'amount_cents',
        'currency_code',
        'billable',
        'receipt_path',
        'receipt_name',
    ];

    protected function casts(): array
    {
        return [
            'expense_date' => 'date',
            'billable' => 'boolean',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }
}
