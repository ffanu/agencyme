<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Carbon;

class Ticket extends Model
{
    protected $fillable = [
        'client_id',
        'project_id',
        'created_by_user_id',
        'assigned_to_user_id',
        'subject',
        'status',
        'priority',
        'last_reply_at',
    ];

    protected function casts(): array
    {
        return [
            'last_reply_at' => 'datetime',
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

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to_user_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(TicketMessage::class)->latest();
    }

    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable')->latest();
    }

    public function slaResponseMinutes(): int
    {
        $priority = (int) $this->priority;

        return match ($priority) {
            3 => 4 * 60,  // High
            2 => 8 * 60,  // Medium
            default => 24 * 60, // Low
        };
    }

    public function slaDueAt(): ?Carbon
    {
        if ($this->status !== 'open') {
            return null;
        }

        $base = $this->last_reply_at ?? $this->created_at;
        if (! $base) {
            return null;
        }

        return Carbon::parse($base)->copy()->addMinutes($this->slaResponseMinutes());
    }

    public function slaState(): string
    {
        $due = $this->slaDueAt();
        if (! $due) {
            return 'n/a';
        }

        $minutes = Carbon::now()->diffInMinutes($due, false);

        if ($minutes < 0) {
            return 'overdue';
        }

        if ($minutes <= 60) {
            return 'due_soon';
        }

        return 'ok';
    }
}
