<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::with('user')->get();
        return view('admin.events.index', compact('events'));
    }

    public function show(Event $event)
    {
        return view('admin.events.show', compact('event'));
    }

    public function create()
    {
        return view('admin.events.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required',
            'date' => 'required|date',
            'time' => 'nullable',
            'location' => 'required',
            'capacity' => 'required|integer|min=1',
            'price' => 'required|numeric|min:0',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('events', 'public');
        }
        $validated['user_id'] = auth()->id();
        $validated['approved'] = true;
        $event = \App\Models\Event::create($validated);
        return redirect()->route('admin.events.show', $event)->with('success', 'Event created successfully.');
    }

    public function edit(Event $event)
    {
        return view('admin.events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $event->update($request->validate([
            'title' => 'required',
            'date' => 'required|date',
            'location' => 'required',
            'description' => 'required',
        ]));
        return redirect()->route('admin.events.index')->with('success', 'Event updated.');
    }

    public function destroy(Event $event)
    {
        $event->delete();
        return redirect()->route('admin.events.index')->with('success', 'Event deleted.');
    }

    public function approve(Event $event)
    {
        $event->approved = true;
        $event->save();
        return redirect()->route('admin.events.index')->with('success', 'Event approved.');
    }
}
