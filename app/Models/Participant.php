<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Participant extends Model
{
    protected $fillable = ['name', 'team_id', 'type'];

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    /**
     * إجمالي نقاط المشارك ده في كل الـ events اللي شارك فيها
     */
    public function totalPoints(): int
    {
        return $this->registrations
            ->map(fn (Registration $r) => $r->result?->points ?? 0)
            ->sum();
    }
}