@extends('layouts.app')

@section('title', 'Edit participant')

@section('content')

    <a href="{{ route('participants.index') }}"
       class="font-mono text-xs text-bone/40 hover:text-bone/70 transition-colors">&larr; BACK TO PARTICIPANTS</a>

    <h1 class="text-3xl font-bold tracking-tight mt-6 mb-10">Edit participant</h1>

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
        <form method="POST" action="{{ route('participants.update', $participant) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium text-bone/80 mb-2">Name</label>
                <input type="text" name="name" id="name" required value="{{ old('name', $participant->name) }}"
                    class="w-full bg-ink border border-line rounded-md px-3 py-2 text-sm text-bone
                           focus:outline-none focus:ring-2 focus:ring-gold/50 focus:border-gold/50">
            </div>

            <div>
                <label class="block text-sm font-medium text-bone/80 mb-2">Type</label>
                <div class="flex gap-4">
                    <label class="flex items-center gap-2 text-sm">
                        <input type="radio" name="type" value="individual" id="type-individual"
                               {{ old('type', $participant->type) === 'individual' ? 'checked' : '' }}>
                        Individual
                    </label>
                    <label class="flex items-center gap-2 text-sm">
                        <input type="radio" name="type" value="team_member" id="type-team-member"
                               {{ old('type', $participant->type) === 'team_member' ? 'checked' : '' }}>
                        Team member
                    </label>
                </div>
            </div>

            <div id="team-select-wrapper" class="{{ old('type', $participant->type) === 'team_member' ? '' : 'hidden' }}">
                <label for="team_id" class="block text-sm font-medium text-bone/80 mb-2">Team</label>
                <select name="team_id" id="team_id"
                    class="w-full bg-ink border border-line rounded-md px-3 py-2 text-sm text-bone
                           focus:outline-none focus:ring-2 focus:ring-gold/50 focus:border-gold/50">
                    <option value="">Select a team</option>
                    @foreach ($teams as $team)
                        <option value="{{ $team->id }}"
                            {{ (string) old('team_id', $participant->team_id) === (string) $team->id ? 'selected' : '' }}>
                            {{ $team->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit"
                class="w-full bg-gold text-ink font-semibold text-sm rounded-md py-2.5 hover:bg-gold/90 transition-colors">
                Save changes
            </button>
        </form>
    </div>

    <script>
        const individualRadio = document.getElementById('type-individual');
        const teamMemberRadio = document.getElementById('type-team-member');
        const teamWrapper = document.getElementById('team-select-wrapper');

        function toggleTeamSelect() {
            teamWrapper.classList.toggle('hidden', !teamMemberRadio.checked);
        }

        individualRadio.addEventListener('change', toggleTeamSelect);
        teamMemberRadio.addEventListener('change', toggleTeamSelect);
    </script>

@endsection