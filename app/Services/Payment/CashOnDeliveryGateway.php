<?php

namespace App\Services\Payment;

use App\Models\Order;
use App\Models\Transaction;

class CashOnDeliveryGateway implements PaymentGatewayInterface
{
    public function getName(): string
    {
        return 'cod';
    }

    public function processPayment(Order $order, array $paymentData): array
    {
        $transaction = Transaction::create([
            'order_id' => $order->id,
            'amount' => $order->total,
            'status' => 'pending',
            'reference_number' => 'COD-' . strtoupper(uniqid()),
            'data' => [
                'gateway' => 'cod',
                'note' => 'Payment to be collected on delivery',
            ],
        ]);

        $order->update([
            'payment_status' => 'pending',
            'payment_method' => 'cod',
        ]);

        return [
            'success' => true,
            'transaction_id' => $transaction->id,
            'reference_number' => $transaction->reference_number,
            'message' => 'Order placed. Payment will be collected on delivery.',
        ];
    }

    public function refund(Order $order, float $amount, ?string $reason = null): array
    {
        return [
            'success' => false,
            'message' => 'Cash on delivery payments cannot be refunded through the system.',
        ];
    }

    public function supportsRefund(): bool
    {
        return false;
    }
}
