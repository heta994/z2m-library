<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PartFeedback extends Model
{
    protected $table = 'part_feedback';

    protected $fillable = [
        'part_id',
        'user_id',
        'name',
        'email',
        'message',
    ];

    public function part(): BelongsTo
    {
        return $this->belongsTo(Part::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
