<?php $error = session('error') ?: $errors->first('error') ?? ''; ?>

<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Alumni System</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }

        body {
            background: url('{{ asset('background.jpg') }}') no-repeat center center fixed;
            background-size: cover;
            background-color: #006400;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #333;
        }

        .login-container {
            background: rgba(255, 255, 255, 0.8);
            padding: 60px 50px;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            width: 95%;
            max-width: 480px;
            text-align: center;
        }

        .logo-img {
            width: 100%;
            max-width: 300px;
            height: auto;
            margin-bottom: 25px;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }

        h2 {
            margin-bottom: 25px;
            color: #006400;
            font-size: 26px;
            font-weight: bold;
        }

        .input-group {
            margin-bottom: 18px;
            text-align: left;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 500;
            color: #2c3e50;
        }

        input,
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #006400;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
            transition: background 0.3s;
        }

        button:hover {
            background: #004d00;
        }

        .links {
            margin-top: 20px;
            font-size: 14px;
        }

        .links a {
            color: #006400;
            text-decoration: none;
            display: block;
            margin-top: 8px;
        }

        .links a:hover {
            text-decoration: underline;
        }

        .error {
            color: red;
            text-align: center;
            font-size: 14px;
            margin-top: 8px;
        }

        #adminCodeGroup {
            display: none;
            animation: fadeIn 0.4s ease-in-out;
        }

        .links a:last-child {
            color: #006400;
            font-weight: bold;
        }

        input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
            background: rgba(255, 255, 255, 0.8);
        }

        .change-container {
            background: rgba(255, 255, 255, 0.6);
            padding: 45px;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.25);
            width: 90%;
            max-width: 520px;
            text-align: center;
            backdrop-filter: blur(4px);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>
    <div class="login-container">
        <img src="{{ asset('logo.png') }}" alt="Logo Sekolah" class="logo-img">
        <h2>Login</h2>
        @if (session('status'))
            <div class="alert alert-success" style="color: green; text-align: center; margin-bottom: 15px;">
                {{ session('status') }}
            </div>
        @endif
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="input-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required
                    placeholder="(student @school.edu.my) / (alumni @gmail.com)" value="{{ old('email') }}">
            </div>

            <div class="input-group">
                <label for="password">Password</label>
                <div style="position: relative;">
                    <input type="password" name="password" id="password" required
                        placeholder="Enter Your Password"
                        style="width: 100%; padding: 12px 45px 12px 12px; border: 1px solid #ccc; border-radius: 8px; font-size: 15px; background: rgba(255,255,255,0.8);">
                    <i class="fas fa-eye" id="togglePassword" onclick="togglePasswordVisibility()"
                        style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #777; z-index: 10;"></i>
                </div>
            </div>

            <div class="input-group">
                <label for="role">Role</label>
                <select id="role" name="role" required onchange="toggleAdminCode()">
                    <option value="">-- Choose a Role --</option>
                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="alumni" {{ old('role') == 'alumni' ? 'selected' : '' }}>Alumni</option>
                    <option value="student" {{ old('role') == 'student' ? 'selected' : '' }}>Student</option>
                </select>
            </div>

            <div class="input-group" id="adminCodeGroup">
                <label for="admin_code">Admin Code</label>
                <input type="text" id="admin_code" name="admin_code" placeholder="Enter Admin Code"
                    value="{{ old('admin_code') }}">
            </div>

            @if ($error)
                <p class="error">{{ $error }}</p>
            @endif

            <button type="submit">Login</button>
        </form>

        <div class="links">
            <a href="{{ route('register') }}">Register a New Account</a>
            <a href="{{ route('password.request') }}">Forgot Password?</a>
        </div>
        <br>

        <footer>
            Copyright &copy; {{ date('Y') }} SMA Lughatul Quran
        </footer>

        <script>
            function toggleAdminCode() {
                const role = document.getElementById('role').value;
                const adminField = document.getElementById('adminCodeGroup');
                adminField.style.display = (role === 'admin') ? 'block' : 'none';
            }

            document.addEventListener('DOMContentLoaded', () => {
                if (document.getElementById('role').value === 'admin') {
                    document.getElementById('adminCodeGroup').style.display = 'block';
                }
            });

            // 🔑 Fungsi baru untuk toggle password
            function togglePasswordVisibility() {
                const passwordField = document.getElementById('password');
                const toggleIcon = document.getElementById('togglePassword');

                if (passwordField.type === 'password') {
                    passwordField.type = 'text';
                    toggleIcon.className = 'fas fa-eye-slash';
                } else {
                    passwordField.type = 'password';
                    toggleIcon.className = 'fas fa-eye';
                }
            }
        </script>
</body>

</html>
