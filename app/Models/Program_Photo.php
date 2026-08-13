<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Program_Photo extends Model
{
    protected $fillable = [
        'program_id',
        'image',
    ];
    public function program()
    {
        return $this->belongsTo(program::class);
    }
}
