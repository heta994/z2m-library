<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Suggestion extends Model
{
    protected $table = 'suggestions';

    protected $fillable = [
        'user_id',
        'type',
        'subject',
        'message',
        'name',
        'email',
        'status',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getFromNameAttribute(): string
    {
        return $this->name ?? $this->user?->name ?? 'Anonymous';
    }

    public function getFromEmailAttribute(): ?string
    {
        return $this->email ?? $this->user?->email;
    }
}
