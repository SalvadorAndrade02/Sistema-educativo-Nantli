<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlatformAdmin extends Model
{
    protected $fillable = [
        'user_id',
        'role',
        'status',
        'created_by',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }

    public function isOwner(): bool
    {
        return $this->role === 'owner'
            && $this->status === 'active';
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }
}
