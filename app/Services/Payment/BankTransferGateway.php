<?php

namespace App\Services\Payment;

use App\Models\Order;
use App\Models\Transaction;

class BankTransferGateway implements PaymentGatewayInterface
{
    public function getName(): string
    {
        return 'bank_transfer';
    }

    public function processPayment(Order $order, array $paymentData): array
    {
        $transaction = Transaction::create([
            'order_id' => $order->id,
            'amount' => $order->total,
            'status' => 'pending',
            'reference_number' => 'BANK-' . strtoupper(uniqid()),
            'data' => [
                'gateway' => 'bank_transfer',
                'bank_name' => $paymentData['bank_name'] ?? null,
                'account_number' => $paymentData['account_number'] ?? null,
            ],
        ]);

        $order->update([
            'payment_status' => 'pending',
        ]);

        return [
            'success' => true,
            'transaction_id' => $transaction->id,
            'reference_number' => $transaction->reference_number,
            'message' => 'Bank transfer initiated. Payment will be confirmed upon receipt.',
        ];
    }

    public function refund(Order $order, float $amount, ?string $reason = null): array
    {
        return [
            'success' => false,
            'message' => 'Bank transfer refunds are processed manually.',
        ];
    }

    public function supportsRefund(): bool
    {
        return false;
    }
}
