@extends('layouts.app')

@section('title', 'Teams')

@section('content')

    <div class="flex items-center justify-between mb-10">
        <div>
            <p class="font-mono text-xs text-gold tracking-widest mb-2">MANAGE</p>
            <h1 class="text-3xl font-bold tracking-tight">Teams</h1>
        </div>
        <a href="{{ route('teams.create') }}"
           class="bg-gold text-ink font-semibold text-sm rounded-md px-4 py-2.5 hover:bg-gold/90 transition-colors">
            + Add team
        </a>
    </div>

    @if ($teams->isEmpty())
        <p class="text-bone/50 text-sm border border-line rounded-lg px-4 py-6 text-center">
            No teams yet. Add your first team above.
        </p>
    @else
        <div class="border border-line rounded-lg divide-y divide-line">
            @foreach ($teams as $team)
                <div class="flex items-center justify-between px-4 py-4">
                    <div>
                        <p class="font-medium text-sm">{{ $team->name }}</p>
                        <p class="text-xs text-bone/40 mt-1">{{ $team->participants_count }} members</p>
                    </div>
                    <div class="flex items-center gap-3 text-sm">
                        <a href="{{ route('teams.edit', $team) }}"
                           class="text-teal-200 hover:text-teal-100 transition-colors">Edit</a>
                        <form action="{{ route('teams.destroy', $team) }}" method="POST"
                              onsubmit="return confirm('Delete {{ $team->name }}? This cannot be undone.');">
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