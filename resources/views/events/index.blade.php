@extends('layouts.app')

@section('title', 'Events')

@section('content')

    <div class="flex items-center justify-between mb-10">
        <div>
            <p class="font-mono text-xs text-gold tracking-widest mb-2">MANAGE</p>
            <h1 class="text-3xl font-bold tracking-tight">Events</h1>
        </div>
        <a href="{{ route('events.create') }}"
           class="bg-gold text-ink font-semibold text-sm rounded-md px-4 py-2.5 hover:bg-gold/90 transition-colors">
            + Add event
        </a>
    </div>

    @if ($events->isEmpty())
        <p class="text-bone/50 text-sm border border-line rounded-lg px-4 py-6 text-center">
            No events yet. Add your first event above.
        </p>
    @else
        <div class="border border-line rounded-lg divide-y divide-line">
            @foreach ($events as $event)
                <div class="flex items-center justify-between px-4 py-4">
                    <div>
                        <p class="font-medium text-sm">{{ $event->name }}</p>
                        <p class="text-xs mt-1">
                            <span class="{{ $event->category === 'sport' ? 'text-gold' : 'text-teal-200' }}">
                                {{ ucfirst($event->category) }}
                            </span>
                            <span class="text-bone/30 mx-1">·</span>
                            <span class="text-bone/40">{{ ucfirst($event->mode) }}</span>
                            <span class="text-bone/30 mx-1">·</span>
                            <span class="text-bone/40">{{ $event->registrations_count }} registered</span>
                        </p>
                    </div>
                    <div class="flex items-center gap-3 text-sm">
                        <a href="{{ route('tournament.enter-result.show', $event) }}"
                           class="text-gold hover:text-gold/80 transition-colors">Enter result</a>
                        <a href="{{ route('events.edit', $event) }}"
                           class="text-teal-200 hover:text-teal-100 transition-colors">Edit</a>
                        <form action="{{ route('events.destroy', $event) }}" method="POST"
                              onsubmit="return confirm('Delete {{ $event->name }}? This cannot be undone.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-300 hover:text-red-200 transition-colors">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

@endsection