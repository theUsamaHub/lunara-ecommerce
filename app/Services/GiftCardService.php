<?php

namespace App\Services;

use App\Models\GiftCard;
use App\Models\Order;
use Illuminate\Support\Str;

class GiftCardService
{
    public function create(array $data): GiftCard
    {
        return GiftCard::create([
            'code' => strtoupper(Str::random(16)),
            'balance' => $data['amount'],
            'initial_amount' => $data['amount'],
            'buyer_id' => $data['buyer_id'] ?? null,
            'recipient_id' => $data['recipient_id'] ?? null,
            'recipient_email' => $data['recipient_email'] ?? null,
            'recipient_name' => $data['recipient_name'] ?? null,
            'message' => $data['message'] ?? null,
            'starts_at' => $data['starts_at'] ?? now(),
            'expires_at' => $data['expires_at'] ?? now()->addYear(),
        ]);
    }

    public function validate(string $code, float $cartTotal): array
    {
        $giftCard = GiftCard::where('code', $code)->first();

        if (!$giftCard) {
            return ['valid' => false, 'message' => 'Gift card not found'];
        }

        if (!$giftCard->isValid()) {
            return ['valid' => false, 'message' => 'This gift card is no longer valid'];
        }

        $discount = min($giftCard->balance, $cartTotal);

        return [
            'valid' => true,
            'gift_card' => $giftCard,
            'discount' => $discount,
            'remaining_balance' => $giftCard->balance - $discount,
            'message' => "Gift card applied! Discount: $" . number_format($discount, 2),
        ];
    }

    public function redeem(GiftCard $giftCard, float $amount): bool
    {
        if ($giftCard->balance < $amount) {
            return false;
        }

        $giftCard->decrement('balance', $amount);

        return true;
    }

    public function applyToOrder(Order $order, GiftCard $giftCard): void
    {
        $discount = min($giftCard->balance, $order->subtotal);

        $this->redeem($giftCard, $discount);

        $order->update([
            'gift_card_id' => $giftCard->id,
            'gift_card_code' => $giftCard->code,
            'discount_amount' => $order->discount_amount + $discount,
            'total' => $order->subtotal + $order->tax_amount + $order->shipping_amount - $order->discount_amount - $discount,
        ]);
    }
}
