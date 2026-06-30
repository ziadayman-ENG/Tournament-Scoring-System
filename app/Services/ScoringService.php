<?php

namespace App\Services;

use App\Models\Registration;
use App\Models\Result;
use InvalidArgumentException;

/**
 * المسؤول عن كل حسابات النقاط في البطولة.
 *
 * نظام النقاط: مبني على "المركز" (position-based).
 * اخترنا الطريقة دي لأنها بتشتغل بنفس الشكل مع كل أنواع الـ events:
 * سواء كانت رياضية (بترتب بالوقت) أو أكاديمية (بترتب بالدرجة)،
 * احنا دايمًا محتاجين بس "المركز النهائي" - فمش محتاجين حالات خاصة
 * لكل نوع event، جدول نقاط واحد بيغطي كل الأنواع.
 */
class ScoringService
{
    /**
     * النقاط اللي كل مركز بياخدها.
     */
    private const POINTS_TABLE = [
        1 => 10,
        2 => 8,
        3 => 6,
        4 => 4,
        5 => 2,
    ];

    private const PARTICIPATION_POINTS = 1;

    /**
     * تحسب كام نقطة المركز ده ياخد.
     */
    public function pointsForPosition(int $position): int
    {
        if ($position < 1) {
            throw new InvalidArgumentException('Position must be 1 or greater.');
        }

        return self::POINTS_TABLE[$position] ?? self::PARTICIPATION_POINTS;
    }

    /**
     * تسجل نتيجة لتسجيل معين: تتأكد من المركز، تحسب النقاط، وتحفظهم.
     */
    public function recordResult(Registration $registration, int $position): Result
    {
        $points = $this->pointsForPosition($position);

        return Result::updateOrCreate(
            ['registration_id' => $registration->id],
            ['position' => $position, 'points' => $points]
        );
    }

    /**
     * ترتيب الأفراد المستقلين حسب إجمالي نقاطهم (الأعلى أولًا).
     * استخدمنا sortByDesc() الجاهزة من Laravel بدل ما نكتب
     * خوارزمية ترتيب من الصفر - وده مثال على "pre-written code".
     */
    public function individualLeaderboard()
    {
        return \App\Models\Participant::where('type', 'individual')
            ->get()
            ->map(fn ($p) => [
                'name' => $p->name,
                'points' => $p->totalPoints(),
            ])
            ->sortByDesc('points')
            ->values();
    }

    /**
     * ترتيب الفرق حسب إجمالي نقاط كل أعضائها.
     */
    public function teamLeaderboard()
    {
        return \App\Models\Team::all()
            ->map(fn ($t) => [
                'name' => $t->name,
                'points' => $t->totalPoints(),
            ])
            ->sortByDesc('points')
            ->values();
    }
}