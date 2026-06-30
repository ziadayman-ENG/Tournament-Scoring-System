<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Participant;
use App\Models\Registration;
use App\Models\Team;
use App\Services\ScoringService;
use Illuminate\Database\Seeder;

class TournamentSeeder extends Seeder
{
    public function run(): void
    {
        $scoring = new ScoringService();

        // 1. عمل 4 فرق
        $teamNames = ['Falcons', 'Ravens', 'Comets', 'Titans'];
        $teams = collect($teamNames)->map(fn ($name) => Team::create(['name' => $name]));

        // 2. عمل 5 أعضاء لكل فريق (إجمالي 20 عضو فريق)
        foreach ($teams as $team) {
            for ($i = 1; $i <= 5; $i++) {
                Participant::create([
                    'name' => $team->name . ' Member ' . $i,
                    'team_id' => $team->id,
                    'type' => 'team_member',
                ]);
            }
        }

        // 3. عمل 20 فرد مستقل
        for ($i = 1; $i <= 20; $i++) {
            Participant::create([
                'name' => 'Individual ' . $i,
                'team_id' => null,
                'type' => 'individual',
            ]);
        }

        // 4. عمل 5 events
        $events = collect([
            ['name' => '100m Sprint', 'category' => 'sport', 'mode' => 'individual'],
            ['name' => 'Relay Race', 'category' => 'sport', 'mode' => 'team'],
            ['name' => 'Math Challenge', 'category' => 'academic', 'mode' => 'individual'],
            ['name' => 'Science Quiz', 'category' => 'academic', 'mode' => 'team'],
            ['name' => 'Chess Tournament', 'category' => 'academic', 'mode' => 'individual'],
        ])->map(fn ($e) => Event::create($e));

        // 5. تسجيل الأفراد المستقلين في الـ events الفردية، وتسجيل نتائج عشوائية
        $individualEvents = $events->where('mode', 'individual');
        $individuals = Participant::where('type', 'individual')->get();

        foreach ($individualEvents as $event) {
            $position = 1;
            foreach ($individuals->shuffle()->take(10) as $participant) {
                $registration = Registration::create([
                    'participant_id' => $participant->id,
                    'event_id' => $event->id,
                ]);
                $scoring->recordResult($registration, $position);
                $position++;
            }
        }

        // 6. تسجيل أعضاء الفرق في الـ events الجماعية، وتسجيل نتائج عشوائية
        $teamEvents = $events->where('mode', 'team');
        foreach ($teamEvents as $event) {
            $position = 1;
            foreach ($teams->shuffle() as $team) {
                // في الـ team events، كل أعضاء الفريق بياخدوا نفس المركز
                foreach ($team->participants as $member) {
                    $registration = Registration::create([
                        'participant_id' => $member->id,
                        'event_id' => $event->id,
                    ]);
                    $scoring->recordResult($registration, $position);
                }
                $position++;
            }
        }
    }
}