<?php
$message = session('success') ? "<p class='success'>" . session('success') . '</p>' : (session('error') ? "<p class='error'>" . session('error') . '</p>' : '');
?>

<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <title>Forgot Password</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: url('{{ asset('background.jpg') }}') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .reset-container {
            background: rgba(255, 255, 255, 0.7);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.25);
            width: 90%;
            max-width: 450px;
            text-align: center;
            backdrop-filter: blur(6px);
        }

        h2 {
            color: #064000;
            margin-bottom: 20px;
            font-weight: 700;
        }

        label {
            font-weight: 600;
            display: block;
            margin-bottom: 8px;
            text-align: left;
            color: #2c3e50;
        }

        input[type="email"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
            background: rgba(255, 255, 255, 0.9);
            margin-bottom: 20px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #064000;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }

        button:hover {
            background: #046004;
        }

        .message {
            margin-top: 15px;
            font-size: 14px;
            font-weight: 600;
        }

        .success {
            color: #0f9d58;
        }

        .error {
            color: #d93025;
        }

        .back-link {
            margin-top: 15px;
        }

        .back-link a {
            text-decoration: none;
            color: #064000;
            font-weight: 600;
        }

        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="reset-container">
        <h2>Forgot Password</h2>
        <form method="POST" action="{{ route('password.email') }}">
            @csrf <!-- ✅ Tambah baris ini -->
            <label for="email">Enter Your Email</label>
            <input type="email" name="email" id="email" required placeholder="example: user@gmail.com">
            <input type="hidden" name="_token" value="{{ csrf_token() }}">
            <button type="submit">Send Reset Link</button>
            {!! $message !!}
        </form>
        <div class="back-link">
            <a href="{{ route('login') }}">← Back to Login</a>
        </div>
    </div>
</body>

</html>
</head>

<body
