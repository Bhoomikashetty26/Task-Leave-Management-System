<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
 // Import Event model

class CalendarController extends Controller
{
    public function calendar()
    {
        // Fetch all events ordered by date (upcoming first)
        $events = Event::orderBy('start', 'asc')->get();

        return view('calendar', compact('events'));
    }

    public function getEvents()
{
    try {
        $events = Event::orderBy('start', 'asc')->get(); // Fetch all events
        return response()->json($events);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
}


public function store(Request $request)
{
    $validated = $request->validate([
        'title' => 'required|string',
        'start' => 'required|date',
        'color' => 'nullable|string',
    ]);

    $event = Event::create($validated);

    return response()->json([
        'message' => 'Event created successfully!',
        'event' => $event
    ], 201);
}

    
public function update(Request $request, $id)
    {
        $event = Event::find($id);
        if (!$event) {
            return response()->json(['error' => 'Event not found'], 404);
        }

        $validatedData = $request->validate([
            'title' => 'required|string',
            'start' => 'required|date',
            'color' => 'nullable|string'
        ]);

        $event->update($validatedData);

        return response()->json($event);
    }

// ✅ Delete event
public function destroy($id)
{
    $event = Event::find($id);
    if (!$event) {
        return response()->json(['error' => 'Event not found'], 404);
    }

    $event->delete();

    return response()->json(['message' => 'Event deleted successfully']);
}
public function getTaskById($id)
{
    $task = Event::find($id);
    if (!$task) {
        return response()->json(['error' => 'Event not found'], 404);
    }
    return response()->json($task);
}
}

