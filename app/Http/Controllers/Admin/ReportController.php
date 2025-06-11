<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class ReportController extends Controller
{
    public function index()
    {
        // Analytics/reporting logic goes here
        return view('admin.reports.index');
    }

    public function activity()
    {
        $logs = \App\Models\ActivityLog::with('user')->orderByDesc('created_at')->paginate(30);
        return view('admin.reports.activity', compact('logs'));
    }

    /**
     * Event attendance report
     */
    public function attendance()
    {
        $events = \App\Models\Event::withCount('tickets')->orderByDesc('tickets_count')->paginate(20);
        return view('admin.reports.attendance', compact('events'));
    }

    /**
     * Revenue report
     */
    public function revenue()
    {
        $events = \App\Models\Event::with(['orders' => function($q) {
            $q->where('payment_status', 'paid');
        }])->get();
        $report = $events->map(function($event) {
            $revenue = $event->orders->sum('total_amount');
            $tickets = $event->orders->sum('quantity');
            return [
                'event' => $event,
                'revenue' => $revenue,
                'tickets' => $tickets
            ];
        });
        $totalRevenue = $report->sum('revenue');
        return view('admin.reports.revenue', compact('report', 'totalRevenue'));
    }

    /**
     * User engagement analytics
     */
    public function engagement()
    {
        $users = \App\Models\User::withCount('tickets')->orderByDesc('tickets_count')->take(20)->get();
        return view('admin.reports.engagement', compact('users'));
    }
}
