@extends('layouts.app')

@section('title', 'Scores')

@section('content')

    <div class="flex items-center justify-between mb-10">
        <div>
            <p class="font-mono text-xs text-gold tracking-widest mb-2">MANAGE</p>
            <h1 class="text-3xl font-bold tracking-tight">Scores</h1>
        </div>
        <a href="{{ route('scores.create') }}"
           class="bg-gold text-ink font-semibold text-sm rounded-md px-4 py-2.5 hover:bg-gold/90 transition-colors">
            + Enter score
        </a>
    </div>

    @if ($results->isEmpty())
        <p class="c-muted text-sm border c-border rounded-lg px-4 py-6 text-center">
            No scores recorded yet.
        </p>
    @else
        <div class="border c-border rounded-lg divide-theme">
            {{-- Header --}}
            <div class="grid grid-cols-4 px-4 py-2 c-muted text-xs font-mono uppercase">
                <span>Participant</span>
                <span>Event</span>
                <span>Position</span>
                <span class="text-right">Points</span>
            </div>
            @foreach ($results as $result)
                <div class="grid grid-cols-4 px-4 py-3 items-center">
                    <div>
                        <p class="text-sm font-medium">{{ $result->registration->participant->name }}</p>
                        <p class="c-muted text-xs">{{ ucfirst($result->registration->participant->type) }}</p>
                    </div>
                    <div>
                        <p class="text-sm">{{ $result->registration->event->name }}</p>
                        <p class="text-xs {{ $result->registration->event->category === 'sport' ? 'text-gold' : 'text-teal-200' }}">
                            {{ ucfirst($result->registration->event->category) }}
                        </p>
                    </div>
                    <span class="font-mono text-sm">{{ $result->position }}</span>
                    <div class="flex items-center justify-end gap-4">
    <span class="font-mono text-sm text-gold">{{ $result->points }}</span>
    <a href="{{ route('scores.edit', $result) }}"
       class="text-teal-200 hover:text-teal-100 text-xs transition-colors">
        Edit
    </a>
    <form action="{{ route('scores.destroy', $result) }}" method="POST"
          onsubmit="return confirm('Delete this result?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="text-red-300 hover:text-red-200 text-xs transition-colors">
            Delete
        </button>
    </form>
</div>
                </div>
            @endforeach
        </div>
    @endif

@endsection