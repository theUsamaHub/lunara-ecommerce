<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class CouponService
{
    public function validate(string $code, float $cartTotal, ?int $userId = null): array
    {
        $coupon = Coupon::where('code', $code)->first();

        if (!$coupon) {
            return ['valid' => false, 'message' => 'Coupon not found'];
        }

        if (!$coupon->isValid()) {
            return ['valid' => false, 'message' => 'This coupon is no longer valid'];
        }

        if ($coupon->min_purchase && $cartTotal < $coupon->min_purchase) {
            return [
                'valid' => false,
                'message' => "Minimum purchase of $" . number_format($coupon->min_purchase, 2) . " required",
            ];
        }

        if ($userId && $coupon->per_customer_limit) {
            $usedCount = Order::where('user_id', $userId)
                ->where('coupon_id', $coupon->id)
                ->count();

            if ($usedCount >= $coupon->per_customer_limit) {
                return ['valid' => false, 'message' => 'You have already used this coupon the maximum number of times'];
            }
        }

        $discount = $coupon->calculateDiscount($cartTotal);

        return [
            'valid' => true,
            'coupon' => $coupon,
            'discount' => $discount,
            'message' => "Coupon applied! You save $" . number_format($discount, 2),
        ];
    }

    public function apply(Order $order, Coupon $coupon): void
    {
        $discount = $coupon->calculateDiscount($order->subtotal);

        $order->update([
            'coupon_id' => $coupon->id,
            'coupon_code' => $coupon->code,
            'discount_amount' => $discount,
            'total' => $order->subtotal + $order->tax_amount + $order->shipping_amount - $discount,
        ]);

        $coupon->increment('times_used');
    }
}
