<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        // Payment management/reporting logic goes here
        return view('admin.payments.index');
    }

    public function show(\App\Models\Order $payment)
    {
        return view('admin.payments.show', ['payment' => $payment]);
    }

    public function refund(\App\Models\Order $payment)
    {
        // Example: Stripe refund logic (if integrated)
        if ($payment->stripe_payment_intent_id && $payment->payment_status === 'paid') {
            try {
                \Stripe\Stripe::setApiKey(config('services.stripe.secret'));
                $refund = \Stripe\Refund::create([
                    'payment_intent' => $payment->stripe_payment_intent_id,
                ]);
                $payment->update(['payment_status' => 'refunded', 'status' => 'refunded']);
                return redirect()->route('admin.payments.show', $payment)->with('success', 'Payment refunded.');
            } catch (\Exception $e) {
                return redirect()->route('admin.payments.show', $payment)->with('error', 'Refund failed: ' . $e->getMessage());
            }
        }
        return redirect()->route('admin.payments.show', $payment)->with('error', 'Refund not possible.');
    }

    public function search(Request $request)
    {
        $query = \App\Models\Order::query();
        if ($request->filled('order_number')) {
            $query->where('order_number', $request->order_number);
        }
        if ($request->filled('email')) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('email', $request->email);
            });
        }
        $payments = $query->with(['user', 'event'])->paginate(20);
        return view('admin.payments.index', compact('payments'));
    }
}
