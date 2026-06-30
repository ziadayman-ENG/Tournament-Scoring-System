@extends('layouts.app')

@section('title', 'Enter result · ' . $event->name)

@section('content')

    <a href="{{ route('events.index') }}"
       class="font-mono text-xs c-muted hover:c-text transition-colors">&larr; BACK TO EVENTS</a>

    <div class="mt-6 mb-10">
        <p class="font-mono text-xs tracking-widest mb-2 {{ $event->category === 'sport' ? 'text-gold' : 'text-teal-200' }}">
            {{ strtoupper($event->category) }} · {{ strtoupper($event->mode) }} EVENT
        </p>
        <h1 class="text-3xl font-bold tracking-tight">{{ $event->name }}</h1>
    </div>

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
        <form method="POST" action="{{ route('tournament.enter-result.store', $event) }}" class="space-y-5">
            @csrf
            <div>
                <label for="registration_id" class="block text-sm font-medium c-muted mb-2">Competitor</label>
                <select name="registration_id" id="registration_id" required
                    class="w-full c-panel border c-border rounded-md px-3 py-2 text-sm c-text
                           focus:outline-none focus:ring-2 focus:ring-gold/50">
                    @foreach ($registrations as $registration)
                        <option value="{{ $registration->id }}">
                            {{ $registration->participant->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="position" class="block text-sm font-medium c-muted mb-2">Finishing position</label>
                <input type="number" name="position" id="position" min="1" required
                    placeholder="e.g. 1"
                    class="w-full c-panel border c-border rounded-md px-3 py-2 text-sm c-text font-mono
                           focus:outline-none focus:ring-2 focus:ring-gold/50">
                <p class="c-muted text-xs mt-2">
                    1st = 10pts · 2nd = 8pts · 3rd = 6pts · 4th = 4pts · 5th = 2pts · Others = 1pt
                </p>
            </div>
            <button type="submit"
                class="w-full bg-gold text-ink font-semibold text-sm rounded-md py-2.5
                       hover:bg-gold/90 transition-colors">
                Save result
            </button>
        </form>
    </div>

@endsection