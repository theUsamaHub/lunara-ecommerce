<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderService
{
    public function createOrder(Cart $cart, array $data): Order
    {
        return DB::transaction(function () use ($cart, $data) {
            $subtotal = $cart->getSubtotal();
            $taxAmount = $subtotal * 0.1; // 10% tax
            $shippingAmount = $data['shipping_amount'] ?? 0;
            $discountAmount = $data['discount_amount'] ?? 0;
            $total = $subtotal + $taxAmount + $shippingAmount - $discountAmount;

            $order = Order::create([
                'user_id' => auth()->id(),
                'order_number' => 'ORD-' . strtoupper(Str::random(10)),
                'status' => 'pending',
                'payment_status' => 'pending',
                'payment_method' => $data['payment_method'],
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'shipping_amount' => $shippingAmount,
                'discount_amount' => $discountAmount,
                'total' => $total,
                'billing_address' => $data['billing_address'],
                'shipping_address' => $data['shipping_address'],
                'shipping_method' => $data['shipping_method'] ?? null,
                'notes' => $data['notes'] ?? null,
                'coupon_id' => $data['coupon_id'] ?? null,
                'coupon_code' => $data['coupon_code'] ?? null,
                'gift_card_id' => $data['gift_card_id'] ?? null,
                'gift_card_code' => $data['gift_card_code'] ?? null,
            ]);

            foreach ($cart->items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'product_variant_id' => $item->product_variant_id,
                    'name' => $item->product->name,
                    'sku' => $item->product->sku,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    'total' => $item->price * $item->quantity,
                ]);

                // Decrease stock
                $product = Product::find($item->product_id);
                $product->decrement('stock', $item->quantity);
            }

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => 'pending',
                'notes' => 'Order placed successfully',
            ]);

            $cart->items()->delete();

            return $order->fresh(['items', 'statusHistory']);
        });
    }

    public function updateStatus(Order $order, string $status, ?string $notes = null): Order
    {
        $previousStatus = $order->status;

        $order->update(['status' => $status]);

        if ($status === 'shipped') {
            $order->update(['shipped_at' => now()]);
        } elseif ($status === 'delivered') {
            $order->update(['delivered_at' => now()]);
        } elseif ($status === 'cancelled') {
            $order->update(['cancelled_at' => now()]);
        }

        OrderStatusHistory::create([
            'order_id' => $order->id,
            'status' => $status,
            'notes' => $notes,
        ]);

        // Send email notification
        if ($order->user && $status !== $previousStatus) {
            try {
                \Illuminate\Support\Facades\Mail::to($order->user->email)
                    ->send(new \App\Mail\OrderStatusUpdate($order, $previousStatus));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Failed to send order status email: ' . $e->getMessage());
            }
        }

        return $order->fresh('statusHistory');
    }

    public function generateOrderNumber(): string
    {
        return 'ORD-' . strtoupper(Str::random(10));
    }
}
