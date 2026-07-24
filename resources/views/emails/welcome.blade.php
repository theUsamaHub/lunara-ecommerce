<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family: 'Space Grotesk', sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #000; color: #fff; padding: 30px; text-align: center; border-radius: 8px 8px 0 0; }
        .content { padding: 30px; background: #f9fafb; text-align: center; }
        .button { display: inline-block; background: #000; color: #fff; padding: 12px 30px; text-decoration: none; border-radius: 25px; margin-top: 20px; }
        .footer { text-align: center; padding: 20px; color: #6b7280; font-size: 14px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>LUNARA</h1>
        <p>Welcome!</p>
    </div>

    <div class="content">
        <h2>Welcome to Lunara, {{ $name }}!</h2>
        <p>Thank you for joining our community. We're excited to have you on board.</p>
        <p>Discover our premium collection of products curated just for you.</p>

        <a href="{{ route('home') }}" class="button">Start Shopping</a>
    </div>

    <div class="footer">
        <p>© {{ date('Y') }} Lunara. All rights reserved.</p>
    </div>
</body>
</html>
