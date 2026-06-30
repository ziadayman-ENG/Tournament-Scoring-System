<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Participant;
use App\Models\Registration;
use App\Models\Result;
use App\Services\ScoringService;
use Illuminate\Http\Request;

class ScoreController extends Controller
{
    public function __construct(private ScoringService $scoring)
    {
    }

    public function index()
    {
        $results = Result::with([
            'registration.participant.team',
            'registration.event',
        ])->latest()->get();

        return view('scores.index', ['results' => $results]);
    }

    public function create()
    {
        $events = Event::orderBy('name')->get();
        $participants = Participant::with('team')->orderBy('name')->get();

        return view('scores.create', [
            'events'       => $events,
            'participants' => $participants,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'participant_id' => ['required', 'exists:participants,id'],
            'event_id'       => ['required', 'exists:events,id'],
            'position'       => ['required', 'integer', 'min:1', 'max:50'],
        ]);

        $registration = Registration::firstOrCreate([
            'participant_id' => $validated['participant_id'],
            'event_id'       => $validated['event_id'],
        ]);

        $this->scoring->recordResult($registration, $validated['position']);

        return redirect()
            ->route('scores.index')
            ->with('status', 'Result saved successfully.');
    }

    public function edit(Result $result)
    {
        $result->load('registration.participant', 'registration.event');
        $events = Event::orderBy('name')->get();
        $participants = Participant::with('team')->orderBy('name')->get();

        return view('scores.edit', [
            'result'       => $result,
            'events'       => $events,
            'participants' => $participants,
        ]);
    }

    public function update(Request $request, Result $result)
    {
        $validated = $request->validate([
            'position' => ['required', 'integer', 'min:1', 'max:50'],
        ]);

        $this->scoring->recordResult($result->registration, $validated['position']);

        return redirect()
            ->route('scores.index')
            ->with('status', 'Result updated successfully.');
    }

    public function destroy(Result $result)
    {
        $result->delete();

        return redirect()
            ->route('scores.index')
            ->with('status', 'Result deleted successfully.');
    }
}