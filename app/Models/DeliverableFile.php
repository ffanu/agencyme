<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeliverableFile extends Model
{
    protected $fillable = [
        'deliverable_id',
        'version',
        'uploaded_by_user_id',
        'path',
        'original_name',
        'mime_type',
        'size_bytes',
    ];

    public function deliverable(): BelongsTo
    {
        return $this->belongsTo(Deliverable::class);
    }

    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by_user_id');
    }
}
