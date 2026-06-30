@extends('layouts.app')

@section('title', 'Leaderboard')

@section('content')

    <div class="mb-12">
        <p class="font-mono text-xs text-gold tracking-widest mb-2">LIVE STANDINGS</p>
        <h1 class="text-3xl font-bold tracking-tight">Tournament leaderboard</h1>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

        {{-- TEAM STANDINGS --}}
        <section>
            <div class="flex items-baseline justify-between mb-5">
                <h2 class="text-lg font-semibold">Team standings</h2>
                <span class="font-mono text-xs c-muted">{{ count($teams) }} teams</span>
            </div>

            @if (count($teams) === 0)
                <p class="c-muted text-sm border c-border rounded-lg px-4 py-6 text-center">No results yet.</p>
            @else
                {{-- Podium top 3 --}}
                <div class="grid grid-cols-3 gap-2 items-end mb-3">
                    @php $podiumOrder = [1, 0, 2]; $heights = [1 => 'h-24', 0 => 'h-32', 2 => 'h-16']; @endphp
                    @foreach ($podiumOrder as $rank)
                        @if (isset($teams[$rank]))
                            <div class="flex flex-col items-center justify-end {{ $heights[$rank] }}">
                                <span class="font-mono text-xl font-bold {{ $rank === 0 ? 'text-gold' : 'c-muted' }} mb-1">
                                    {{ $rank + 1 }}
                                </span>
                                <div class="w-full rounded-t-lg border-t-2 px-2 py-2 text-center
                                    {{ $rank === 0 ? 'border-gold bg-gold/10' : 'c-panel border-t c-border' }}">
                                    <p class="font-semibold text-xs truncate">{{ $teams[$rank]['name'] }}</p>
                                    <p class="font-mono text-base {{ $rank === 0 ? 'text-gold' : '' }}">
                                        {{ $teams[$rank]['points'] }}
                                    </p>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>

                @if (count($teams) > 3)
                    <div class="border c-border rounded-lg divide-theme">
                        @foreach ($teams as $index => $team)
                            @if ($index >= 3)
                                <div class="flex items-center justify-between px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <span class="font-mono c-muted text-sm w-5">{{ $index + 1 }}</span>
                                        <span class="text-sm">{{ $team['name'] }}</span>
                                    </div>
                                    <span class="font-mono text-sm c-muted">{{ $team['points'] }}</span>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endif
            @endif
        </section>

        {{-- INDIVIDUAL STANDINGS --}}
        <section>
            <div class="flex items-baseline justify-between mb-5">
                <h2 class="text-lg font-semibold">Individual standings</h2>
                <span class="font-mono text-xs c-muted">{{ count($individuals) }} competitors</span>
            </div>

            @if (count($individuals) === 0)
                <p class="c-muted text-sm border c-border rounded-lg px-4 py-6 text-center">No results yet.</p>
            @else
                <div class="border c-border rounded-lg divide-theme">
                    @foreach ($individuals as $index => $person)
                        <div class="flex items-center justify-between px-4 py-3 {{ $index < 3 ? 'bg-teal/10' : '' }}">
                            <div class="flex items-center gap-3">
                                <span class="font-mono text-sm w-5 {{ $index === 0 ? 'text-gold' : ($index < 3 ? 'text-teal-200' : 'c-muted') }}">
                                    {{ $index + 1 }}
                                </span>
                                <span class="text-sm">{{ $person['name'] }}</span>
                            </div>
                            <span class="font-mono text-sm {{ $index === 0 ? 'text-gold' : 'c-muted' }}">
                                {{ $person['points'] }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>

@endsection