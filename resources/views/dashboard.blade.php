@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <div class="mb-10">
        <p class="font-mono text-xs text-gold tracking-widest mb-2">OVERVIEW</p>
        <h1 class="text-3xl font-bold tracking-tight">Dashboard</h1>
    </div>

    {{-- Stats --}}
    @php
        $stats = [
            ['label' => 'Teams',        'value' => \App\Models\Team::count(),        'route' => 'teams.index'],
            ['label' => 'Participants', 'value' => \App\Models\Participant::count(), 'route' => 'participants.index'],
            ['label' => 'Events',       'value' => \App\Models\Event::count(),       'route' => 'events.index'],
            ['label' => 'Results',      'value' => \App\Models\Result::count(),      'route' => 'scores.index'],
        ];
    @endphp

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-12">
        @foreach ($stats as $stat)
            <a href="{{ route($stat['route']) }}"
               class="c-panel border rounded-lg px-5 py-5 hover:border-gold/40 transition-colors">
                <p class="font-mono text-3xl font-bold text-gold">{{ $stat['value'] }}</p>
                <p class="c-muted text-sm mt-1">{{ $stat['label'] }}</p>
            </a>
        @endforeach
    </div>

    {{-- Quick actions --}}
    <div class="mb-10">
        <h2 class="text-lg font-semibold mb-4">Quick actions</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
            @foreach ([
                ['label' => '+ Add team',        'route' => 'teams.create'],
                ['label' => '+ Add participant', 'route' => 'participants.create'],
                ['label' => '+ Add event',       'route' => 'events.create'],
                ['label' => '+ Enter score',     'route' => 'scores.create'],
            ] as $action)
                <a href="{{ route($action['route']) }}"
                   class="c-panel border c-border rounded-lg px-4 py-3 text-sm font-medium text-gold
                          hover:border-gold/50 transition-colors text-center">
                    {{ $action['label'] }}
                </a>
            @endforeach
        </div>
    </div>

    {{-- Navigation cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <a href="{{ route('tournament.leaderboard') }}"
           class="c-panel border c-border rounded-lg p-5 hover:border-gold/40 transition-colors">
            <p class="font-mono text-xs text-gold tracking-widest mb-2">STANDINGS</p>
            <p class="font-semibold">Leaderboard</p>
            <p class="c-muted text-sm mt-1">View team & individual rankings</p>
        </a>
        <a href="{{ route('tournament.winners') }}"
           class="c-panel border c-border rounded-lg p-5 hover:border-gold/40 transition-colors">
            <p class="font-mono text-xs text-gold tracking-widest mb-2">RESULTS</p>
            <p class="font-semibold">Winners</p>
            <p class="c-muted text-sm mt-1">See the top team & individual</p>
        </a>
        <a href="{{ route('scores.index') }}"
           class="c-panel border c-border rounded-lg p-5 hover:border-gold/40 transition-colors">
            <p class="font-mono text-xs text-gold tracking-widest mb-2">MANAGE</p>
            <p class="font-semibold">Scores</p>
            <p class="c-muted text-sm mt-1">Enter & manage all results</p>
        </a>
    </div>

@endsection