<!DOCTYPE html>
<html>
<head>
    <title>Verify Email</title>
</head>
<body>
    <h1>Verify Your Email</h1>
    <p>Click the link below to verify your email:</p>
    <a href="{{ config('app.url') }}/verify-email/{{ $token }}">Verify Email</a>
    <p><strong>Note:</strong> This link expires in 1 minute. If you don't verify your email within this time, your account will be automatically deleted.</p>
</body>
</html>

