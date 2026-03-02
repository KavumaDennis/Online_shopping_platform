<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'Inter', Helvetica, Arial, sans-serif; line-height: 1.6; color: #1a1a1a; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 40px auto; padding: 40px; border: 1px solid #f0f0f0; }
        .header { text-align: center; margin-bottom: 40px; }
        .logo { font-size: 24px; font-weight: 800; tracking-tighter: -0.05em; color: #000; text-transform: uppercase; }
        .gift-card { background: #000; color: #fff; padding: 40px; text-align: center; margin: 30px 0; border: 1px solid #333; }
        .amount { font-size: 32px; font-weight: 800; margin-bottom: 10px; color: #fff; }
        .code { font-family: monospace; font-size: 24px; font-weight: 800; letter-spacing: 4px; color: #facc15; }
        .message { font-style: italic; color: #4b5563; border-left: 4px solid #e5e7eb; padding-left: 20px; margin: 30px 0; }
        .btn { display: inline-block; background: #000; color: #fff; text-decoration: none; padding: 15px 30px; font-weight: 800; font-size: 12px; text-transform: uppercase; letter-spacing: 2px; }
        .footer { text-align: center; font-size: 10px; color: #9ca3af; margin-top: 40px; text-transform: uppercase; letter-spacing: 1px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">SHOPMODERN</div>
        </div>
        
        <p>Hello,</p>
        <p><strong>{{ $giftCard->purchaser->name }}</strong> has sent you a digital gift card!</p>
        
        @if($customMessage)
        <div class="message">
            "{{ $customMessage }}"
        </div>
        @endif

        <div class="gift-card">
            <div class="amount">UGX {{ number_format($giftCard->amount) }}</div>
            <p style="font-size: 10px; text-transform: uppercase; letter-spacing: 3px; color: #666; margin-bottom: 20px;">Redemption Sequence</p>
            <div class="code">{{ $giftCard->code }}</div>
        </div>

        <p>To redeem this gift card, simply log in to your dashboard, navigate to <strong>Exchanges & Gift Cards</strong>, and enter the sequence code above.</p>

        <div style="text-align: center; margin-top: 40px;">
            <a href="{{ route('gift-cards.claim', ['code' => $giftCard->code]) }}" class="btn">Claim Credits Now</a>
        </div>

        <div class="footer">
            &copy; {{ date('Y') }} SHOPMODERN. All rights reserved.
        </div>
    </div>
</body>
</html>
