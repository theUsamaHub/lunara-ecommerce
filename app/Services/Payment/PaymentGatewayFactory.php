<?php

namespace App\Services\Payment;

class PaymentGatewayFactory
{
    protected static array $gateways = [
        'mock_payment' => MockPaymentGateway::class,
        'bank_transfer' => BankTransferGateway::class,
    ];

    public static function make(string $gateway): PaymentGatewayInterface
    {
        $class = static::$gateways[$gateway] ?? null;

        if (!$class) {
            throw new \InvalidArgumentException("Payment gateway [{$gateway}] is not supported.");
        }

        return new $class();
    }

    public static function extend(string $name, string $class): void
    {
        static::$gateways[$name] = $class;
    }

    public static function getAvailable(): array
    {
        return array_keys(static::$gateways);
    }
}
