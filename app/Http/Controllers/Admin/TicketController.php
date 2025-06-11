<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::with(['event', 'user'])->get();
        return view('admin.tickets.index', compact('tickets'));
    }

    public function show(Ticket $ticket)
    {
        return view('admin.tickets.show', compact('ticket'));
    }

    public function destroy(Ticket $ticket)
    {
        $ticket->delete();
        return redirect()->route('admin.tickets.index')->with('success', 'Ticket deleted.');
    }

    public function create()
    {
        // You may want to pass events and users for dropdowns
        $events = \App\Models\Event::all();
        $users = \App\Models\User::all();
        return view('admin.tickets.create', compact('events', 'users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_id' => 'required|exists:events,id',
            'user_id' => 'required|exists:users,id',
            'status' => 'required|string',
        ]);
        $ticket = Ticket::create($validated);
        return redirect()->route('admin.tickets.show', $ticket)->with('success', 'Ticket created.');
    }

    public function edit(Ticket $ticket)
    {
        $events = \App\Models\Event::all();
        $users = \App\Models\User::all();
        return view('admin.tickets.edit', compact('ticket', 'events', 'users'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'event_id' => 'required|exists:events,id',
            'user_id' => 'required|exists:users,id',
            'status' => 'required|string',
        ]);
        $ticket->update($validated);
        return redirect()->route('admin.tickets.show', $ticket)->with('success', 'Ticket updated.');
    }
}
