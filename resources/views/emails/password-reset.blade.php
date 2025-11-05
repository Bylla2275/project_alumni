<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <title>Password Reset Link</title>
</head>
<body>
    <p>Assalamualaikum,</p>
    <p>Click the link below to reset your password:</p>
    <p>
        <a href="{{ url('reset-password?token=' . $token) }}">
            Password Reset
        </a>
    </p>
    <p>This link is valid for 30 minutes only.</p>
    <p>Thank you,<br>SMA Lughatul Quran</p>
</body>
</html>
