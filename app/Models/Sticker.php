<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sticker extends Model
{
    protected $fillable = [
        'batch_id',
        'generator',
        'avery_template',
        'part_id',
        'quantity',
        'print_page',
        'label',
        'generated_by',
    ];

    public function part()
    {
        return $this->belongsTo(Part::class);
    }

    public function generatedBy()
    {
        return $this->belongsTo(User::class, 'generated_by');
    }
}
