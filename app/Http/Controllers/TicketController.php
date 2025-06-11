<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Event;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Laravel\Cashier\Cashier;

class TicketController extends Controller
{
    /**
     * Display a listing of user's tickets.
     */
    public function index()
    {
        $tickets = Ticket::with(['event', 'order'])
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('tickets.index', compact('tickets'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Ticket $ticket)
    {
        // Ensure user can only view their own tickets
        if ($ticket->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $ticket->load(['event', 'order']);
        
        return view('tickets.show', compact('ticket'));
    }

    /**
     * Purchase tickets for an event
     */
    public function purchase(Request $request, Event $event)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:10',
            'payment_method' => 'required|string',
        ]);

        $quantity = $request->input('quantity');
        
        // Check if event has enough tickets available
        if ($event->available_tickets < $quantity) {
            return redirect()->back()
                ->with('error', 'Not enough tickets available. Only ' . $event->available_tickets . ' tickets left.');
        }

        // Calculate total amount
        $totalAmount = $event->price * $quantity;

        try {
            DB::transaction(function () use ($request, $event, $quantity, $totalAmount) {
                // Create the order
                $order = Order::create([
                    'user_id' => Auth::id(),
                    'event_id' => $event->id,
                    'quantity' => $quantity,
                    'total_amount' => $totalAmount,
                    'status' => 'pending',
                    'payment_status' => 'pending'
                ]);

                // For free events, mark as completed immediately
                if ($event->price == 0) {
                    $order->markAsCompleted();
                    
                    // Create tickets
                    for ($i = 0; $i < $quantity; $i++) {
                        Ticket::create([
                            'event_id' => $event->id,
                            'user_id' => Auth::id(),
                            'order_id' => $order->id,
                            'status' => 'active'
                        ]);
                    }

                    return redirect()->route('orders.show', $order)
                        ->with('success', 'Free tickets secured successfully!');
                }

                // For paid events, process payment with Stripe
                $user = Auth::user();

                // Create payment intent
                $paymentIntent = $user->createPaymentIntent(
                    $totalAmount * 100, // Stripe expects cents
                    $request->input('payment_method'),
                    [
                        'metadata' => [
                            'order_id' => $order->id,
                            'event_id' => $event->id,
                            'event_title' => $event->title,
                            'quantity' => $quantity
                        ]
                    ]
                );

                // Update order with payment intent ID
                $order->update([
                    'stripe_payment_intent_id' => $paymentIntent->id
                ]);

                // Confirm payment
                $paymentIntent->confirm();

                // If payment is successful, create tickets
                if ($paymentIntent->status === 'succeeded') {
                    $order->markAsCompleted();
                    
                    // Create tickets
                    for ($i = 0; $i < $quantity; $i++) {
                        Ticket::create([
                            'event_id' => $event->id,
                            'user_id' => Auth::id(),
                            'order_id' => $order->id,
                            'status' => 'active'
                        ]);
                    }

                    return redirect()->route('orders.show', $order)
                        ->with('success', 'Payment successful! Your tickets have been issued.');
                } else {
                    $order->update(['status' => 'failed', 'payment_status' => 'failed']);
                    throw new \Exception('Payment was not successful.');
                }
            });

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Payment failed: ' . $e->getMessage());
        }
    }

    /**
     * Download ticket as PDF
     */
    public function download(Ticket $ticket)
    {
        // Ensure user can only download their own tickets
        if ($ticket->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // For now, return a simple view. In production, you'd generate a PDF
        $ticket->load(['event', 'order']);
        
        return view('tickets.download', compact('ticket'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ticket $ticket)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ticket $ticket)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ticket $ticket)
    {
        //
    }
}
