@extends('layouts.app')

@section('title', 'Edit score')

@section('content')

    <a href="{{ route('scores.index') }}"
       class="font-mono text-xs c-muted hover:c-text transition-colors">&larr; BACK TO SCORES</a>

    <h1 class="text-3xl font-bold tracking-tight mt-6 mb-10">Edit score</h1>

    {{-- Current info (read-only) --}}
    <div class="c-panel border c-border rounded-lg p-4 max-w-md mb-6">
        <p class="text-xs c-muted font-mono mb-3">CURRENT RESULT</p>
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div>
                <p class="c-muted text-xs mb-1">Participant</p>
                <p class="font-medium">{{ $result->registration->participant->name }}</p>
            </div>
            <div>
                <p class="c-muted text-xs mb-1">Event</p>
                <p class="font-medium">{{ $result->registration->event->name }}</p>
            </div>
            <div>
                <p class="c-muted text-xs mb-1">Current position</p>
                <p class="font-mono text-gold font-bold">{{ $result->position }}</p>
            </div>
            <div>
                <p class="c-muted text-xs mb-1">Current points</p>
                <p class="font-mono text-gold font-bold">{{ $result->points }}</p>
            </div>
        </div>
    </div>

    @if ($errors->any())
        <div class="mb-6 border border-red-400/40 bg-red-400/10 text-red-200 px-4 py-3 rounded-md text-sm max-w-md">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="c-panel border c-border rounded-lg p-6 max-w-md">
        <form method="POST" action="{{ route('scores.update', $result) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="position" class="block text-sm font-medium c-muted mb-2">
                    New finishing position
                </label>
                <input type="number" name="position" id="position"
                    min="1" max="50" required
                    value="{{ old('position', $result->position) }}"
                    class="w-full c-panel border c-border rounded-md px-3 py-2 text-sm c-text font-mono
                           focus:outline-none focus:ring-2 focus:ring-gold/50">
                <p class="c-muted text-xs mt-2">
                    1st = 10pts · 2nd = 8pts · 3rd = 6pts · 4th = 4pts · 5th = 2pts · Others = 1pt
                </p>
            </div>

            <button type="submit"
                class="w-full bg-gold text-ink font-semibold text-sm rounded-md py-2.5
                       hover:bg-gold/90 transition-colors">
                Save changes
            </button>
        </form>
    </div>

@endsection