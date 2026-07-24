<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\Payment\PaymentGatewayFactory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function createPaymentIntent(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
        ]);

        $order = Order::findOrFail($request->order_id);

        if ($order->user_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $gateway = PaymentGatewayFactory::make('stripe');
        $result = $gateway->processPayment($order, []);

        return response()->json($result);
    }

    public function stripeSuccess(Request $request)
    {
        $paymentIntentId = $request->get('payment_intent');

        if (!$paymentIntentId) {
            return redirect()->route('home')->with('error', 'Invalid payment');
        }

        $gateway = PaymentGatewayFactory::make('stripe');
        $result = $gateway->confirmPayment($paymentIntentId);

        if ($result['success']) {
            return redirect()->route('orders.show', $result['order'])
                ->with('success', 'Payment successful! Your order has been placed.');
        }

        return redirect()->route('home')->with('error', 'Payment failed');
    }

    public function paypalCallback(Request $request)
    {
        $token = $request->get('token');
        $orderId = $request->get('order');

        if (!$token || !$orderId) {
            return redirect()->route('home')->with('error', 'Invalid PayPal callback');
        }

        $order = Order::findOrFail($orderId);
        $gateway = PaymentGatewayFactory::make('paypal');

        // Get PayPal order ID from transaction
        $transaction = $order->transactions()->where('status', 'pending')->first();
        if (!$transaction) {
            return redirect()->route('home')->with('error', 'No pending transaction found');
        }

        $paypalOrderId = $transaction->data['paypal_order_id'] ?? null;
        if (!$paypalOrderId) {
            return redirect()->route('home')->with('error', 'Invalid PayPal order');
        }

        $result = $gateway->capturePayment($paypalOrderId);

        if ($result['success']) {
            return redirect()->route('orders.show', $order)
                ->with('success', 'Payment successful! Your order has been placed.');
        }

        return redirect()->route('home')->with('error', 'Payment failed');
    }

    public function paypalCancel(Request $request)
    {
        return redirect()->route('checkout.index')
            ->with('error', 'Payment was cancelled');
    }

    public function webhook(Request $request)
    {
        $payload = $request->all();
        $sigHeader = $request->header('Stripe-Signature');

        $gateway = PaymentGatewayFactory::make('stripe');
        $gateway->handleWebhook($payload, $sigHeader);

        return response()->json(['status' => 'success']);
    }
}
