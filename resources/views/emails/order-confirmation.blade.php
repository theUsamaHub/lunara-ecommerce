<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family: 'Space Grotesk', sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #000; color: #fff; padding: 30px; text-align: center; border-radius: 8px 8px 0 0; }
        .header h1 { margin: 0; font-size: 24px; }
        .content { padding: 30px; background: #f9fafb; }
        .order-info { background: #fff; padding: 20px; border-radius: 8px; margin-bottom: 20px; }
        .order-info h2 { margin-top: 0; font-size: 18px; }
        .item { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #e5e7eb; }
        .total { font-weight: bold; font-size: 18px; margin-top: 20px; padding-top: 10px; border-top: 2px solid #000; }
        .button { display: inline-block; background: #000; color: #fff; padding: 12px 30px; text-decoration: none; border-radius: 25px; margin-top: 20px; }
        .footer { text-align: center; padding: 20px; color: #6b7280; font-size: 14px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>LUNARA</h1>
        <p>Order Confirmation</p>
    </div>

    <div class="content">
        <div class="order-info">
            <h2>Thank you for your order!</h2>
            <p>Your order <strong>{{ $order->order_number }}</strong> has been received and is being processed.</p>
        </div>

        <div class="order-info">
            <h2>Order Details</h2>
            @foreach($items as $item)
                <div class="item">
                    <span>{{ $item->name }} × {{ $item->quantity }}</span>
                    <span>${{ number_format($item->total, 2) }}</span>
                </div>
            @endforeach

            <div style="margin-top: 15px;">
                <div class="item">
                    <span>Subtotal</span>
                    <span>${{ number_format($order->subtotal, 2) }}</span>
                </div>
                <div class="item">
                    <span>Tax</span>
                    <span>${{ number_format($order->tax_amount, 2) }}</span>
                </div>
                <div class="item">
                    <span>Shipping</span>
                    <span>${{ number_format($order->shipping_amount, 2) }}</span>
                </div>
                @if($order->discount_amount > 0)
                    <div class="item" style="color: #059669;">
                        <span>Discount</span>
                        <span>-${{ number_format($order->discount_amount, 2) }}</span>
                    </div>
                @endif
                <div class="total">
                    <span>Total</span>
                    <span>${{ number_format($order->total, 2) }}</span>
                </div>
            </div>
        </div>

        @if($order->shipping_address)
            <div class="order-info">
                <h2>Shipping Address</h2>
                <p>
                    {{ $order->shipping_address['name'] }}<br>
                    {{ $order->shipping_address['street'] }}<br>
                    {{ $order->shipping_address['city'] }}, {{ $order->shipping_address['state'] }} {{ $order->shipping_address['zip_code'] }}<br>
                    {{ $order->shipping_address['country'] }}
                </p>
            </div>
        @endif

        <div style="text-align: center;">
            <a href="{{ route('orders.show', $order) }}" class="button">View Order</a>
        </div>
    </div>

    <div class="footer">
        <p>© {{ date('Y') }} Lunara. All rights reserved.</p>
    </div>
</body>
</html>
