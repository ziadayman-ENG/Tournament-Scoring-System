@extends('layouts.app')

@section('title', 'Add event')

@section('content')

    <a href="{{ route('events.index') }}"
       class="font-mono text-xs tracking-tight c-text hover:text-bone/70 transition-colors">&larr; BACK TO EVENTS</a>

    <h1 class="text-3xl font-bold tracking-tight mt-6 mb-10">Add a new event</h1>

    @if ($errors->any())
        <div class="mb-6 border border-red-400/40 bg-red-400/10 text-red-200 px-4 py-3 rounded-md text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="border border-line rounded-lg p-6 max-w-md bg-panel">
        <form method="POST" action="{{ route('events.store') }}" class="space-y-5">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-bone/80 mb-2">Event name</label>
                <input type="text" name="name" id="name" required value="{{ old('name') }}"
                    placeholder="e.g. 100m Sprint"
                    class="w-full bg-ink border border-line rounded-md px-3 py-2 text-sm text-bone
                           focus:outline-none focus:ring-2 focus:ring-gold/50 focus:border-gold/50">
            </div>

            <div>
                <label class="block text-sm font-medium text-bone/80 mb-2">Category</label>
                <div class="flex gap-4">
                    <label class="flex items-center gap-2 text-sm text-white">
                        <input type="radio" name="category" value="sport"
                               {{ old('category', 'sport') === 'sport' ? 'checked' : '' }}>
                        Sport
                    </label>
                    <label class="flex items-center gap-2 text-sm text-white">
                        <input type="radio" name="category" value="academic"
                               {{ old('category') === 'academic' ? 'checked' : '' }}>
                        Academic
                    </label>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-bone/80 mb-2">Mode</label>
                <div class="flex gap-4">
                    <label class="flex items-center gap-2 text-sm text-white">
                        <input type="radio" name="mode" value="individual"
                               {{ old('mode', 'individual') === 'individual' ? 'checked' : '' }}>
                        Individual
                    </label>
                    <label class="flex items-center gap-2 text-sm text-white">
                        <input type="radio" name="mode" value="team"
                               {{ old('mode') === 'team' ? 'checked' : '' }}>
                        Team
                    </label>
                </div>
            </div>

            <button type="submit"
                class="w-full bg-gold text-ink font-semibold text-sm rounded-md py-2.5 hover:bg-gold/90 transition-colors">
                Save event
            </button>
        </form>
    </div>

@endsection
