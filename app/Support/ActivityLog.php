<?php

namespace App\Support;

use App\Models\Activity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

final class ActivityLog
{
    /**
     * @param  array<string, mixed>  $meta
     */
    public static function add(string $action, ?Model $subject = null, array $meta = []): void
    {
        $user = Auth::user();

        Activity::query()->create([
            'user_id' => $user?->id,
            'action' => $action,
            'subject_type' => $subject ? $subject::class : null,
            'subject_id' => $subject?->getKey(),
            'meta' => $meta ?: null,
        ]);
    }
}

