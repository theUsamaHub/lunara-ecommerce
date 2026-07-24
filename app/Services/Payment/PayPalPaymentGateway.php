<?php

namespace App\Services\Payment;

use App\Models\Order;
use App\Models\Transaction;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PayPalPaymentGateway implements PaymentGatewayInterface
{
    public function getName(): string
    {
        return 'paypal';
    }

    protected function getAccessToken(): ?string
    {
        try {
            $response = Http::withBasicAuth(
                config('services.paypal.client_id'),
                config('services.paypal.client_secret')
            )->post('https://api-m.sandbox.paypal.com/v1/oauth2/token', [
                'grant_type' => 'client_credentials',
            ]);

            if ($response->successful()) {
                return $response->json('access_token');
            }

            return null;
        } catch (\Exception $e) {
            Log::error('PayPal access token failed: ' . $e->getMessage());
            return null;
        }
    }

    public function processPayment(Order $order, array $paymentData): array
    {
        try {
            $accessToken = $this->getAccessToken();

            if (!$accessToken) {
                return [
                    'success' => false,
                    'message' => 'Failed to connect to PayPal',
                ];
            }

            $response = Http::withToken($accessToken)
                ->post('https://api-m.sandbox.paypal.com/v2/checkout/orders', [
                    'intent' => 'CAPTURE',
                    'purchase_units' => [
                        [
                            'reference_id' => $order->order_number,
                            'description' => "Order #{$order->order_number}",
                            'amount' => [
                                'currency_code' => strtoupper(config('cashier.currency', 'usd')),
                                'value' => number_format($order->total, 2, '.', ''),
                            ],
                        ],
                    ],
                    'application_context' => [
                        'return_url' => route('payment.paypal.callback', ['order' => $order->id]),
                        'cancel_url' => route('payment.paypal.cancel', ['order' => $order->id]),
                    ],
                ]);

            if ($response->successful()) {
                $paypalOrder = $response->json();
                $approvalUrl = collect($paypalOrder['links'])->firstWhere('rel', 'approve')['href'] ?? null;

                // Store PayPal order ID
                $order->update([
                    'payment_status' => 'pending',
                ]);

                Transaction::create([
                    'order_id' => $order->id,
                    'amount' => $order->total,
                    'status' => 'pending',
                    'reference_number' => $paypalOrder['id'],
                    'data' => [
                        'gateway' => 'paypal',
                        'paypal_order_id' => $paypalOrder['id'],
                    ],
                ]);

                return [
                    'success' => true,
                    'approval_url' => $approvalUrl,
                    'paypal_order_id' => $paypalOrder['id'],
                ];
            }

            return [
                'success' => false,
                'message' => 'Failed to create PayPal order',
            ];
        } catch (\Exception $e) {
            Log::error('PayPal payment failed: ' . $e->getMessage());

            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    public function capturePayment(string $paypalOrderId): array
    {
        try {
            $accessToken = $this->getAccessToken();

            $response = Http::withToken($accessToken)
                ->post("https://api-m.sandbox.paypal.com/v2/checkout/orders/{$paypalOrderId}/capture");

            if ($response->successful()) {
                $result = $response->json();

                $order = Order::whereHas('transactions', function ($q) use ($paypalOrderId) {
                    $q->where('reference_number', $paypalOrderId);
                })->first();

                if ($order && $result['status'] === 'COMPLETED') {
                    $order->update([
                        'payment_status' => 'paid',
                        'status' => 'processing',
                    ]);

                    Transaction::where('reference_number', $paypalOrderId)
                        ->update(['status' => 'completed']);
                }

                return [
                    'success' => true,
                    'order' => $order,
                ];
            }

            return [
                'success' => false,
                'message' => 'Failed to capture PayPal payment',
            ];
        } catch (\Exception $e) {
            Log::error('PayPal capture failed: ' . $e->getMessage());

            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    public function refund(Order $order, float $amount, ?string $reason = null): array
    {
        // PayPal refund would require additional API calls
        return [
            'success' => false,
            'message' => 'PayPal refunds are processed through the PayPal dashboard',
        ];
    }

    public function supportsRefund(): bool
    {
        return false;
    }
}
