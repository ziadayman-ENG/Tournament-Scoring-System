<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use App\Models\Team;
use Illuminate\Http\Request;

class ParticipantController extends Controller
{
    /**
     * عرض كل المشاركين (أفراد وأعضاء فرق)
     */
    public function index()
    {
        $participants = Participant::with('team')->orderBy('name')->get();

        return view('participants.index', ['participants' => $participants]);
    }

    /**
     * عرض فورم إضافة مشارك جديد
     */
    public function create()
    {
        $teams = Team::orderBy('name')->get();

        return view('participants.create', ['teams' => $teams]);
    }

    /**
     * حفظ مشارك جديد
     */
    public function store(Request $request)
    {
        $validated = $this->validateParticipant($request);

        Participant::create($validated);

        return redirect()
            ->route('participants.index')
            ->with('status', 'Participant added successfully.');
    }

    /**
     * عرض فورم تعديل مشارك
     */
    public function edit(Participant $participant)
    {
        $teams = Team::orderBy('name')->get();

        return view('participants.edit', ['participant' => $participant, 'teams' => $teams]);
    }

    /**
     * حفظ التعديل على المشارك
     */
    public function update(Request $request, Participant $participant)
    {
        $validated = $this->validateParticipant($request, $participant);

        $participant->update($validated);

        return redirect()
            ->route('participants.index')
            ->with('status', 'Participant updated successfully.');
    }

    /**
     * حذف مشارك
     */
    public function destroy(Participant $participant)
    {
        $participant->delete();

        return redirect()
            ->route('participants.index')
            ->with('status', 'Participant deleted successfully.');
    }

    /**
     * قواعد التحقق المشتركة بين store و update.
     * منعنا تكرار اسم المشارك، وتأكدنا إن لو النوع "team_member"
     * يبقى لازم team_id يكون موجود فعليًا، ولو "individual" يبقى team_id فاضي.
     */
    private function validateParticipant(Request $request, ?Participant $ignoring = null): array
    {
        $uniqueRule = 'unique:participants,name';
        if ($ignoring) {
            $uniqueRule .= ',' . $ignoring->id;
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', $uniqueRule],
            'type' => ['required', 'in:individual,team_member'],
            'team_id' => ['nullable', 'required_if:type,team_member', 'exists:teams,id'],
        ]);

        // لو فرد مستقل، نتأكد إن team_id يفضل فاضي حتى لو حد بعته بالغلط
        if ($validated['type'] === 'individual') {
            $validated['team_id'] = null;
        }

        return $validated;
    }
}