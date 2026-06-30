<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Result extends Model
{
    protected $fillable = ['registration_id', 'position', 'points'];

    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class);
    }
}