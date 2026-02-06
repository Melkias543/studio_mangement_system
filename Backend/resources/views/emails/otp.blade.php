<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Verification Code</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9fafb; color: #111827; }
        .container { max-width: 520px; margin: 24px auto; background: #ffffff; padding: 24px; border-radius: 8px; border: 1px solid #e5e7eb; }
        .code { font-size: 28px; font-weight: bold; letter-spacing: 6px; padding: 12px 16px; background: #f3f4f6; display: inline-block; border-radius: 6px; }
        .muted { color: #6b7280; font-size: 12px; }
    </style>
    </head>
<body>
    <div class="container">
        <h2>Verify your email</h2>
        <p>Use the following one-time code to verify your account:</p>
        <p class="code">{{ $otp }}</p>
        <p class="muted">This code expires in 10 minutes. If you didn't request this, you can ignore this email.</p>
    </div>
</body>
</html>


