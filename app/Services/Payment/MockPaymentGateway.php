<?php

namespace App\Services\Payment;

use App\Models\Order;
use App\Models\Transaction;

class MockPaymentGateway implements PaymentGatewayInterface
{
    public function getName(): string
    {
        return 'mock_payment';
    }

    public function processPayment(Order $order, array $paymentData): array
    {
        $transaction = Transaction::create([
            'order_id' => $order->id,
            'amount' => $order->total,
            'status' => 'completed',
            'reference_number' => 'MOCK-' . strtoupper(uniqid()),
            'data' => [
                'gateway' => 'mock',
                'card_last_four' => $paymentData['card_number'] ?? '4242',
                'card_type' => 'visa',
            ],
        ]);

        $order->update([
            'payment_status' => 'paid',
        ]);

        return [
            'success' => true,
            'transaction_id' => $transaction->id,
            'reference_number' => $transaction->reference_number,
            'message' => 'Payment processed successfully (mock)',
        ];
    }

    public function refund(Order $order, float $amount, ?string $reason = null): array
    {
        $transaction = Transaction::create([
            'order_id' => $order->id,
            'amount' => -$amount,
            'status' => 'completed',
            'reference_number' => 'REFUND-' . strtoupper(uniqid()),
            'data' => [
                'gateway' => 'mock',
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
            'reference_number' => $transaction->reference_number,
            'message' => 'Refund processed successfully (mock)',
        ];
    }

    public function supportsRefund(): bool
    {
        return true;
    }
}
