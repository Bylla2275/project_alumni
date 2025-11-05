<?php
$message = session('reset_success') ?? (isset($message) ? $message : '');
$showForm = !isset($message) || str_contains($message, 'Kata laluan tidak');
?>

<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">

    <title>Password Reset</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: url('background.jpg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }

        .reset-box {
            background: rgba(255, 255, 255, 0.8);
            padding: 40px;
            border-radius: 15px;
            width: 90%;
            max-width: 450px;
            text-align: center;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
        }

        input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #064000;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }

        .success {
            color: #0f9d58;
        }

        .error {
            color: #d93025;
        }
    </style>
</head>

<body>
    <div class="reset-box">
        <h2>Password Reset</h2>
        <form method="POST" action="{{ route('password.reset') }}">
            @csrf <!-- ✅ Tambah baris ini -->
            <input type="password" name="newPassword" placeholder="New Password" required>
            <input type="password" name="confirmPassword" placeholder="Confirm Password" required>
            <input type="hidden" name="_token" value="{{ csrf_token() }}">
            <button type="submit">Reset</button>
            {!! $message !!}
        </form>
        <p><a href="{{ route('login') }}">← Back to Login</a></p>
    </div>
</body>

</html>
