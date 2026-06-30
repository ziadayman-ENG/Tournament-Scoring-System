@extends('layouts.app')

@section('title', 'Winners')

@section('content')

    <div class="mb-12">
        <p class="font-mono text-xs text-gold tracking-widest mb-2">FINAL RESULTS</p>
        <h1 class="text-3xl font-bold tracking-tight">Winners</h1>
    </div>

    @if (!$winnerTeam && !$winnerPlayer)
        <p class="c-muted text-sm border c-border rounded-lg px-4 py-6 text-center">
            No results recorded yet. Enter scores first.
        </p>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-16">

            {{-- Winner Team --}}
            <div class="c-panel border border-gold/40 rounded-xl p-8 text-center">
                <p class="font-mono text-xs text-gold tracking-widest mb-4">WINNER TEAM</p>
                <div class="text-5xl mb-4">🏆</div>
                <p class="text-2xl font-bold">{{ $winnerTeam['name'] ?? '—' }}</p>
                <p class="font-mono text-gold text-3xl font-bold mt-2">{{ $winnerTeam['points'] ?? 0 }}</p>
                <p class="c-muted text-sm mt-1">points</p>
            </div>

            {{-- Winner Individual --}}
            <div class="c-panel border border-gold/40 rounded-xl p-8 text-center">
                <p class="font-mono text-xs text-gold tracking-widest mb-4">WINNER INDIVIDUAL</p>
                <div class="text-5xl mb-4">🥇</div>
                <p class="text-2xl font-bold">{{ $winnerPlayer['name'] ?? '—' }}</p>
                <p class="font-mono text-gold text-3xl font-bold mt-2">{{ $winnerPlayer['points'] ?? 0 }}</p>
                <p class="c-muted text-sm mt-1">points</p>
            </div>
        </div>

        {{-- Full standings --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <h2 class="text-lg font-semibold mb-4">Team standings</h2>
                <div class="border c-border rounded-lg divide-theme">
                    @foreach ($teams as $i => $team)
                        <div class="flex items-center justify-between px-4 py-3">
                            <div class="flex items-center gap-3">
                                <span class="font-mono text-sm w-5 {{ $i === 0 ? 'text-gold' : 'c-muted' }}">{{ $i + 1 }}</span>
                                <span class="text-sm">{{ $team['name'] }}</span>
                            </div>
                            <span class="font-mono text-sm {{ $i === 0 ? 'text-gold' : 'c-muted' }}">{{ $team['points'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
            <div>
                <h2 class="text-lg font-semibold mb-4">Individual standings</h2>
                <div class="border c-border rounded-lg divide-theme">
                    @foreach ($individuals as $i => $person)
                        <div class="flex items-center justify-between px-4 py-3">
                            <div class="flex items-center gap-3">
                                <span class="font-mono text-sm w-5 {{ $i === 0 ? 'text-gold' : 'c-muted' }}">{{ $i + 1 }}</span>
                                <span class="text-sm">{{ $person['name'] }}</span>
                            </div>
                            <span class="font-mono text-sm {{ $i === 0 ? 'text-gold' : 'c-muted' }}">{{ $person['points'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

@endsection