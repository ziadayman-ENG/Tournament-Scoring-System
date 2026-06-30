<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Team extends Model
{
    protected $fillable = ['name'];

    public function participants(): HasMany
    {
        return $this->hasMany(Participant::class);
    }

    /**
     * إجمالي نقاط الفريق = مجموع نقاط كل أعضائه في كل الـ events
     */
    public function totalPoints(): int
    {
        return $this->participants
            ->flatMap(fn (Participant $p) => $p->registrations)
            ->map(fn (Registration $r) => $r->result?->points ?? 0)
            ->sum();
    }
}