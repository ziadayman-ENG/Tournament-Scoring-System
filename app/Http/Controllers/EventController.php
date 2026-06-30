<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    /**
     * عرض كل الـ events
     */
    public function index()
    {
        $events = Event::withCount('registrations')->orderBy('name')->get();

        return view('events.index', ['events' => $events]);
    }

    /**
     * عرض فورم إضافة event جديد
     */
    public function create()
    {
        return view('events.create');
    }

    /**
     * حفظ event جديد
     */
    public function store(Request $request)
    {
        $validated = $this->validateEvent($request);

        Event::create($validated);

        return redirect()
            ->route('events.index')
            ->with('status', 'Event added successfully.');
    }

    /**
     * عرض فورم تعديل event
     */
    public function edit(Event $event)
    {
        return view('events.edit', ['event' => $event]);
    }

    /**
     * حفظ التعديل على الـ event
     */
    public function update(Request $request, Event $event)
    {
        $validated = $this->validateEvent($request, $event);

        $event->update($validated);

        return redirect()
            ->route('events.index')
            ->with('status', 'Event updated successfully.');
    }

    /**
     * حذف event
     */
    public function destroy(Event $event)
    {
        $event->delete();

        return redirect()
            ->route('events.index')
            ->with('status', 'Event deleted successfully.');
    }

    /**
     * قواعد التحقق المشتركة بين store و update
     */
    private function validateEvent(Request $request, ?Event $ignoring = null): array
    {
        $uniqueRule = 'unique:events,name';
        if ($ignoring) {
            $uniqueRule .= ',' . $ignoring->id;
        }

        return $request->validate([
            'name' => ['required', 'string', 'max:255', $uniqueRule],
            'category' => ['required', 'in:sport,academic'],
            'mode' => ['required', 'in:individual,team'],
        ]);
    }
}