<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use App\Services\ScoringService;
use Illuminate\Http\Request;

class TournamentController extends Controller
{
    public function __construct(private ScoringService $scoring)
    {
    }

    public function leaderboard()
    {
        return view('tournament.leaderboard', [
            'teams' => $this->scoring->teamLeaderboard(),
            'individuals' => $this->scoring->individualLeaderboard(),
        ]);
    }

        public function winners()
    {
        $teams       = $this->scoring->teamLeaderboard();
        $individuals = $this->scoring->individualLeaderboard();

        return view('tournament.winners', [
            'winnerTeam'   => $teams->first(),
            'winnerPlayer' => $individuals->first(),
            'teams'        => $teams,
            'individuals'  => $individuals,
        ]);
    }
    
    public function showResultForm(Event $event)
    {
        $registrations = $event->registrations()->with('participant')->get();

        return view('tournament.enter-result', [
            'event' => $event,
            'registrations' => $registrations,
        ]);
    }

    public function storeResult(Request $request, Event $event)
    {
        $validated = $request->validate([
            'registration_id' => ['required', 'exists:registrations,id'],
            'position' => ['required', 'integer', 'min:1', 'max:50'],
        ]);

        $registration = Registration::findOrFail($validated['registration_id']);

        $this->scoring->recordResult($registration, $validated['position']);

        return redirect()
            ->route('tournament.leaderboard')
            ->with('status', 'Result saved successfully.');
    }
}