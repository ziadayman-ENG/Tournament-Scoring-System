<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    /**
     * عرض كل الفرق
     */
    public function index()
    {
        $teams = Team::withCount('participants')->get();

        return view('teams.index', ['teams' => $teams]);
    }

    /**
     * عرض فورم إضافة فريق جديد
     */
    public function create()
    {
        return view('teams.create');
    }

    /**
     * حفظ فريق جديد
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:teams,name'],
        ]);

        Team::create($validated);

        return redirect()
            ->route('teams.index')
            ->with('status', 'Team added successfully.');
    }

    /**
     * عرض فورم تعديل فريق موجود
     */
    public function edit(Team $team)
    {
        return view('teams.edit', ['team' => $team]);
    }

    /**
     * حفظ التعديل على الفريق
     */
    public function update(Request $request, Team $team)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:teams,name,' . $team->id],
        ]);

        $team->update($validated);

        return redirect()
            ->route('teams.index')
            ->with('status', 'Team updated successfully.');
    }

    /**
     * حذف فريق
     */
    public function destroy(Team $team)
    {
        $team->delete();

        return redirect()
            ->route('teams.index')
            ->with('status', 'Team deleted successfully.');
    }
}