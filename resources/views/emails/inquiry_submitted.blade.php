<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #eee; }
        .header { background: #000; color: #fff; padding: 10px 20px; text-align: center; }
        .content { padding: 20px; }
        .footer { font-size: 12px; color: #777; text-align: center; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>New Inquiry Submitted</h1>
        </div>
        <div class="content">
            <p><strong>Type:</strong> {{ $type }}</p>
            <p><strong>Subject:</strong> {{ $subject }}</p>
            <p><strong>User:</strong> {{ $user->name }} ({{ $user->email }})</p>
            <hr>
            <p><strong>Message:</strong></p>
            <p>{{ $body }}</p>
            @if(isset($order_id))
                <p><strong>Order ID:</strong> #ORD-{{ str_pad($order_id, 5, '0', STR_PAD_LEFT) }}</p>
            @endif
        </div>
        <div class="footer">
            <p>This is an automated notification from ShopModern Admin.</p>
        </div>
    </div>
</body>
</html>
