<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Account - Alumni System</title>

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
            /* Hilangkan flex center */
            padding: 20px;
            min-height: 100vh;
        }

        .register-container {
            background: rgba(255, 255, 255, 0.85);
            padding: 40px 30px;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            width: 95%;
            max-width: 480px;
            margin: 20px auto;
            text-align: center;
        }

        .logo-img {
            width: 100%;
            max-width: 300px;
            margin-bottom: 25px;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }

        h4 {
            color: #006400;
            font-size: 20px;
            margin-bottom: 15px;
            font-weight: bold;
        }

        .form-group {
            text-align: left;
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-weight: 500;
            margin-bottom: 6px;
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
            margin-top: 15px;
            font-size: 14px;
        }

        .links a {
            color: #006400;
            text-decoration: none;
        }

        .links a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="register-container">
        <img src="{{ asset('logo.png') }}" alt="Logo Sekolah" class="logo-img"
            style="width: 100%; height: auto; max-height: 120px; object-fit: contain; margin: 0 auto;">
        <h4>Register a New Account</h4>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <label for="fullname">Full Name</label>
                <input type="text" id="fullname" name="fullname" value="{{ old('fullname') }}" required
                    placeholder="Enter your fullname">
                @error('fullname')
                    <div style="color: red; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                    placeholder="(student @school.edu.my) / (alumni @gmail.com)">
                @error('email')
                    <div style="color: red; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>


            <div class="form-group">
                <label for="password">Password</label>
                <div style="position: relative;">
                    <input type="password" name="password" id="password" required placeholder="Enter your password"
                        style="width: 100%; padding: 12px 45px 12px 12px; border: 1px solid #ccc; border-radius: 8px; font-size: 15px; background: rgba(255,255,255,0.8);">
                    <i class="fas fa-eye" id="togglePassword" onclick="togglePasswordVisibility()"
                        style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #777; z-index: 10;"></i>
                </div>

                <!-- Nota Syarat Kata Laluan -->
                <div class="password-requirements"
                    style="margin-top: 8px; text-align: left; padding: 10px; background: #f8f9fa; border-radius: 6px; border: 1px solid #e9ecef; font-size: 13px; color: #6c757d; line-height: 1.4;">
                    <strong style="color: #495057; font-size: 13px;">Password must contain:</strong>
                    <ul style="margin: 5px 0 0 15px; padding: 0; list-style-type: none;">
                        <li>✅ Minimum 8 characters</li>
                        <li>✅ One uppercase letter (A-Z)</li>
                        <li>✅ One lowercase letter (a-z)</li>
                        <li>✅ One number (0-9)</li>
                        <li>✅ One special symbol (!@#$%^&*)</li>
                    </ul>
                </div>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirm Password</label>
                <div style="position: relative;">
                    <input type="password" name="password_confirmation" id="password_confirmation" required
                        placeholder="Confirm your password"
                        style="width: 100%; padding: 12px 45px 12px 12px; border: 1px solid #ccc; border-radius: 8px; font-size: 15px; background: rgba(255,255,255,0.8);">
                    <i class="fas fa-eye" id="toggleConfirmPassword" onclick="toggleConfirmPasswordVisibility()"
                        style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #777; z-index: 10;"></i>
                </div>
            </div>

            <div class="form-group">
                <label for="role">Role</label>
                <select id="role" name="role" required>
                    <option value="">-- Choose a Role --</option>
                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="alumni" {{ old('role') == 'alumni' ? 'selected' : '' }}>Alumni</option>
                    <option value="student" {{ old('role') == 'student' ? 'selected' : '' }}>Student</option>
                </select>
                @error('role')
                    <div style="color: red; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit">Register</button>
        </form>

        <div class="links">
            <a href="{{ route('login') }}">← Back to Login</a>
        </div>
        <br>
        <footer>
            Copyright &copy; {{ date('Y') }} SMA Lughatul Quran
        </footer>
    </div>
    <script>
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

        function toggleConfirmPasswordVisibility() {
            const confirmPasswordField = document.getElementById('password_confirmation');
            const toggleIcon = document.getElementById('toggleConfirmPassword');

            if (confirmPasswordField.type === 'password') {
                confirmPasswordField.type = 'text';
                toggleIcon.className = 'fas fa-eye-slash';
            } else {
                confirmPasswordField.type = 'password';
                toggleIcon.className = 'fas fa-eye';
            }
        }
    </script>
</body>

</html>
