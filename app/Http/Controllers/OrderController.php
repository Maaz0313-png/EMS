<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Display a listing of user's orders.
     */
    public function index()
    {
        $orders = Order::with(['event', 'tickets'])
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    /**
     * Display the specified order.
     */
    public function show(Order $order)
    {
        // Ensure user can only view their own orders
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $order->load(['event', 'tickets', 'user']);
        
        return view('orders.show', compact('order'));
    }

    /**
     * Cancel an order (if allowed)
     */
    public function cancel(Order $order)
    {
        // Ensure user can only cancel their own orders
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // Only allow cancellation of pending orders or within a certain timeframe
        if ($order->status !== 'pending' && $order->created_at->diffInHours(now()) > 24) {
            return redirect()->back()
                ->with('error', 'This order cannot be cancelled.');
        }

        // For paid orders, you would need to handle refunds through Stripe
        // For now, we'll just mark as cancelled
        $order->update(['status' => 'cancelled']);
        
        // Mark all tickets as cancelled
        $order->tickets()->update(['status' => 'cancelled']);

        return redirect()->route('orders.index')
            ->with('success', 'Order cancelled successfully.');
    }
}
