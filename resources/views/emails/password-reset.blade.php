<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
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
