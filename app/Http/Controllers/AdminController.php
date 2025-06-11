<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard');
    }

    public function approveEvent(\App\Models\Event $event)
    {
        if (!auth()->user()->hasPermission('manage_events')) {
            abort(403);
        }
        $event->approved = true;
        $event->save();
        return redirect()->route('admin.events')->with('success', 'Event approved.');
    }
}
