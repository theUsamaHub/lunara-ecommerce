<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family: 'Space Grotesk', sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #000; color: #fff; padding: 30px; text-align: center; border-radius: 8px 8px 0 0; }
        .content { padding: 30px; background: #f9fafb; }
        .tracking-box { background: #fff; padding: 20px; border-radius: 8px; text-align: center; margin: 20px 0; }
        .tracking-number { font-size: 24px; font-weight: bold; letter-spacing: 2px; }
        .button { display: inline-block; background: #000; color: #fff; padding: 12px 30px; text-decoration: none; border-radius: 25px; margin-top: 20px; }
        .footer { text-align: center; padding: 20px; color: #6b7280; font-size: 14px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>LUNARA</h1>
        <p>Your Order Has Been Shipped!</p>
    </div>

    <div class="content">
        <p>Great news! Your order <strong>{{ $order->order_number }}</strong> has been shipped and is on its way to you.</p>

        <div class="tracking-box">
            <p style="margin-bottom: 10px;">Carrier: {{ $carrier }}</p>
            <p class="tracking-number">{{ $trackingNumber }}</p>
        </div>

        <div style="text-align: center;">
            <a href="{{ route('orders.show', $order) }}" class="button">Track Order</a>
        </div>
    </div>

    <div class="footer">
        <p>© {{ date('Y') }} Lunara. All rights reserved.</p>
    </div>
</body>
</html>
