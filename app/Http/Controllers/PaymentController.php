<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /**
     * Show a simple payment instructions page (placeholder)
     */
    public function showPaymentPage($orderId)
    {
        $order = Order::findOrFail($orderId);

        // Only owner or admin can view
        if ($order->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        return view('payments.pay', compact('order'));
    }

    /**
     * Simulate payment callback from gateway
     */
    public function callback(Request $request, $orderId)
    {
        $order = Order::findOrFail($orderId);

        // Example: mark payment completed
        $order->update(['status' => 'processing']);

        // You would create a Payment record here, and process the gateway payload

        return redirect()->route('order.show', $order->id)->with('success', 'Pembayaran diterima (simulasi).');
    }

    /**
     * Redirect user to fake payment gateway (placeholder)
     */
    public function redirectToGateway(Request $request, $orderId)
    {
        $order = Order::findOrFail($orderId);

        // In real integration, redirect to payment gateway
        // For now, redirect back with success
        return redirect()->route('payment.callback', $order->id);
    }
}
