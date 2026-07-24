<?php

namespace App\Services\Payment;

use App\Models\Order;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Stripe\Exception\ApiErrorException;
use Stripe\PaymentIntent;
use Stripe\Refund;
use Stripe\Stripe;
use Stripe\Webhook;

class StripePaymentGateway implements PaymentGatewayInterface
{
    public function __construct()
    {
        Stripe::setApiKey(config('services.stripe.secret'));
    }

    public function getName(): string
    {
        return 'stripe';
    }

    public function processPayment(Order $order, array $paymentData): array
    {
        try {
            // Create or retrieve Stripe customer
            $user = $order->user;
            $stripeCustomerId = null;

            if ($user) {
                if ($user->stripe_id) {
                    $stripeCustomerId = $user->stripe_id;
                } else {
                    $customer = $user->createAsStripeCustomer([
                        'email' => $user->email,
                        'name' => $user->name,
                    ]);
                    $stripeCustomerId = $customer->id;
                }
            }

            // Create PaymentIntent
            $paymentIntent = PaymentIntent::create([
                'amount' => (int) ($order->total * 100), // Convert to cents
                'currency' => strtolower(config('cashier.currency', 'usd')),
                'customer' => $stripeCustomerId,
                'description' => "Order #{$order->order_number}",
                'metadata' => [
                    'order_id' => $order->id,
                    'order_number' => $order->order_number,
                ],
                'automatic_payment_methods' => [
                    'enabled' => true,
                ],
            ]);

            // Update order with payment intent ID
            $order->update([
                'stripe_payment_intent_id' => $paymentIntent->id,
            ]);

            // Create transaction record
            $transaction = Transaction::create([
                'order_id' => $order->id,
                'payment_method_id' => null,
                'amount' => $order->total,
                'status' => 'pending',
                'reference_number' => $paymentIntent->id,
                'data' => [
                    'gateway' => 'stripe',
                    'payment_intent_id' => $paymentIntent->id,
                    'client_secret' => $paymentIntent->client_secret,
                ],
            ]);

            return [
                'success' => true,
                'client_secret' => $paymentIntent->client_secret,
                'payment_intent_id' => $paymentIntent->id,
                'transaction_id' => $transaction->id,
            ];
        } catch (ApiErrorException $e) {
            Log::error('Stripe payment failed: ' . $e->getMessage());

            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    public function confirmPayment(string $paymentIntentId): array
    {
        try {
            $paymentIntent = PaymentIntent::retrieve($paymentIntentId);

            if ($paymentIntent->status === 'succeeded') {
                $order = Order::where('stripe_payment_intent_id', $paymentIntentId)->first();

                if ($order) {
                    $order->update([
                        'payment_status' => 'paid',
                        'status' => 'processing',
                    ]);

                    // Update transaction
                    Transaction::where('reference_number', $paymentIntentId)
                        ->update(['status' => 'completed']);

                    // Send confirmation email
                    if ($order->user) {
                        \Illuminate\Support\Facades\Mail::to($order->user->email)
                            ->send(new \App\Mail\OrderConfirmation($order));
                    }
                }

                return [
                    'success' => true,
                    'order' => $order,
                ];
            }

            return [
                'success' => false,
                'message' => 'Payment not completed',
            ];
        } catch (ApiErrorException $e) {
            Log::error('Stripe payment confirmation failed: ' . $e->getMessage());

            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    public function refund(Order $order, float $amount, ?string $reason = null): array
    {
        try {
            $refund = Refund::create([
                'payment_intent' => $order->stripe_payment_intent_id,
                'amount' => (int) ($amount * 100),
                'reason' => $reason ?? 'requested_by_customer',
            ]);

            // Create refund transaction
            $transaction = Transaction::create([
                'order_id' => $order->id,
                'amount' => -$amount,
                'status' => 'completed',
                'reference_number' => $refund->id,
                'data' => [
                    'gateway' => 'stripe',
                    'refund_id' => $refund->id,
                    'reason' => $reason,
                ],
            ]);

            $order->update([
                'payment_status' => 'refunded',
                'status' => 'refunded',
            ]);

            return [
                'success' => true,
                'transaction_id' => $transaction->id,
                'reference_number' => $refund->id,
                'message' => 'Refund processed successfully',
            ];
        } catch (ApiErrorException $e) {
            Log::error('Stripe refund failed: ' . $e->getMessage());

            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    public function supportsRefund(): bool
    {
        return true;
    }

    public function handleWebhook(array $payload, string $sigHeader): void
    {
        try {
            $event = Webhook::constructEvent(
                json_encode($payload),
                $sigHeader,
                config('services.stripe.webhook_secret')
            );

            switch ($event->type) {
                case 'payment_intent.succeeded':
                    $paymentIntent = $event->data->object;
                    $this->confirmPayment($paymentIntent->id);
                    break;

                case 'payment_intent.payment_failed':
                    $paymentIntent = $event->data->object;
                    $order = Order::where('stripe_payment_intent_id', $paymentIntent->id)->first();
                    if ($order) {
                        $order->update(['payment_status' => 'failed']);
                        Transaction::where('reference_number', $paymentIntent->id)
                            ->update(['status' => 'failed']);
                    }
                    break;
            }
        } catch (\Exception $e) {
            Log::error('Stripe webhook error: ' . $e->getMessage());
        }
    }
}
