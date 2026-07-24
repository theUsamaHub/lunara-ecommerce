<?php

namespace App\Services\Payment;

use App\Models\Order;

interface PaymentGatewayInterface
{
    public function getName(): string;

    public function processPayment(Order $order, array $paymentData): array;

    public function refund(Order $order, float $amount, ?string $reason = null): array;

    public function supportsRefund(): bool;
}
