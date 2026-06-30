@extends('layouts.app')

@section('title', 'Enter score')

@section('content')

    <a href="{{ route('scores.index') }}"
       class="font-mono text-xs c-muted hover:c-text transition-colors">&larr; BACK TO SCORES</a>

    <h1 class="text-3xl font-bold tracking-tight mt-6 mb-10">Enter a score</h1>

    @if ($errors->any())
        <div class="mb-6 border border-red-400/40 bg-red-400/10 text-red-200 px-4 py-3 rounded-md text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="c-panel border c-border rounded-lg p-6 max-w-md">
        <form method="POST" action="{{ route('scores.store') }}" class="space-y-5">
            @csrf

            <div>
                <label for="participant_id" class="block text-sm font-medium c-muted mb-2">Participant</label>
                <select name="participant_id" id="participant_id" required
                    class="w-full c-panel border c-border rounded-md px-3 py-2 text-sm c-text
                           focus:outline-none focus:ring-2 focus:ring-gold/50">
                    <option value="">Select participant</option>
                    @foreach ($participants as $participant)
                        <option value="{{ $participant->id }}" {{ old('participant_id') == $participant->id ? 'selected' : '' }}>
                            {{ $participant->name }}
                            @if ($participant->type === 'team_member')
                                ({{ $participant->team?->name }})
                            @endif
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="event_id" class="block text-sm font-medium c-muted mb-2">Event</label>
                <select name="event_id" id="event_id" required
                    class="w-full c-panel border c-border rounded-md px-3 py-2 text-sm c-text
                           focus:outline-none focus:ring-2 focus:ring-gold/50">
                    <option value="">Select event</option>
                    @foreach ($events as $event)
                        <option value="{{ $event->id }}" {{ old('event_id') == $event->id ? 'selected' : '' }}>
                            {{ $event->name }} ({{ ucfirst($event->category) }} · {{ ucfirst($event->mode) }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="position" class="block text-sm font-medium c-muted mb-2">Finishing position</label>
                <input type="number" name="position" id="position" min="1" max="50" required
                    value="{{ old('position') }}" placeholder="e.g. 1"
                    class="w-full c-panel border c-border rounded-md px-3 py-2 text-sm c-text font-mono
                           focus:outline-none focus:ring-2 focus:ring-gold/50">
                <p class="c-muted text-xs mt-2">1st = 10pts · 2nd = 8pts · 3rd = 6pts · 4th = 4pts · 5th = 2pts · Others = 1pt</p>
            </div>

            <button type="submit"
                class="w-full bg-gold text-ink font-semibold text-sm rounded-md py-2.5 hover:bg-gold/90 transition-colors">
                Save score
            </button>
        </form>
    </div>

@endsection@extends('layouts.app')

@section('title', 'Enter score')

@section('content')

    <a href="{{ route('scores.index') }}"
       class="font-mono text-xs c-muted hover:c-text transition-colors">&larr; BACK TO SCORES</a>

    <h1 class="text-3xl font-bold tracking-tight mt-6 mb-10">Enter a score</h1>

    @if ($errors->any())
        <div class="mb-6 border border-red-400/40 bg-red-400/10 text-red-200 px-4 py-3 rounded-md text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="c-panel border c-border rounded-lg p-6 max-w-md">
        <form method="POST" action="{{ route('scores.store') }}" class="space-y-5">
            @csrf

            <div>
                <label for="participant_id" class="block text-sm font-medium c-muted mb-2">Participant</label>
                <select name="participant_id" id="participant_id" required
                    class="w-full c-panel border c-border rounded-md px-3 py-2 text-sm c-text
                           focus:outline-none focus:ring-2 focus:ring-gold/50">
                    <option value="">Select participant</option>
                    @foreach ($participants as $participant)
                        <option value="{{ $participant->id }}" {{ old('participant_id') == $participant->id ? 'selected' : '' }}>
                            {{ $participant->name }}
                            @if ($participant->type === 'team_member')
                                ({{ $participant->team?->name }})
                            @endif
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="event_id" class="block text-sm font-medium c-muted mb-2">Event</label>
                <select name="event_id" id="event_id" required
                    class="w-full c-panel border c-border rounded-md px-3 py-2 text-sm c-text
                           focus:outline-none focus:ring-2 focus:ring-gold/50">
                    <option value="">Select event</option>
                    @foreach ($events as $event)
                        <option value="{{ $event->id }}" {{ old('event_id') == $event->id ? 'selected' : '' }}>
                            {{ $event->name }} ({{ ucfirst($event->category) }} · {{ ucfirst($event->mode) }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="position" class="block text-sm font-medium c-muted mb-2">Finishing position</label>
                <input type="number" name="position" id="position" min="1" max="50" required
                    value="{{ old('position') }}" placeholder="e.g. 1"
                    class="w-full c-panel border c-border rounded-md px-3 py-2 text-sm c-text font-mono
                           focus:outline-none focus:ring-2 focus:ring-gold/50">
                <p class="c-muted text-xs mt-2">1st = 10pts · 2nd = 8pts · 3rd = 6pts · 4th = 4pts · 5th = 2pts · Others = 1pt</p>
            </div>

            <button type="submit"
                class="w-full bg-gold text-ink font-semibold text-sm rounded-md py-2.5 hover:bg-gold/90 transition-colors">
                Save score
            </button>
        </form>
    </div>

@endsection