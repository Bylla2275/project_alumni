<?php
$message = $message ?? '';
$redirect = $redirect ?? false;
?>

<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password - SMA Lughatul Quran</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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

        h2 {
            color: #064000;
            margin-bottom: 25px;
            font-weight: 700;
        }

        .form-group {
            text-align: left;
            margin-bottom: 18px;
        }

        label {
            font-weight: 600;
            margin-bottom: 6px;
            display: block;
            color: #064000;
        }

        input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
            background: rgba(255, 255, 255, 0.8);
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
            margin-top: 15px;
            transition: background 0.3s;
        }

        button:hover {
            background: #1e9614;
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

        footer {
            background: #006400;
            color: white;
            text-align: center;
            padding: 10px;
            font-size: 14px;
            position: fixed;
            bottom: 0;
            width: 100%;
            z-index: 999;
        }

        html,
        body {
            margin: 0;
            padding: 0;
        }
    </style>

    @if ($redirect)
        <script>
            setTimeout(() => {
                window.location.href = '/';
            }, 1500);
        </script>
    @endif
</head>

<body>
    <div class="change-container">
        <h2>Change Password</h2>
        <form method="POST" action="{{ route('change-password.update') }}">
            @csrf

            <!-- Kata Laluan Semasa -->
            <div class="form-group">
                <label for="currentPassword">Change Current Password</label>
                <div style="position: relative;">
                    <input type="password" name="currentPassword" id="currentPassword" required
                        placeholder="Enter current password"
                        style="width: 100%; padding: 12px 45px 12px 12px; border: 1px solid #ccc; border-radius: 8px; font-size: 15px; background: rgba(255,255,255,0.8);">
                    <i class="fas fa-eye" id="toggleCurrent" onclick="togglePassword('currentPassword')"
                        style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #777; z-index: 10;"></i>
                </div>
            </div>

            <!-- Kata Laluan Baharu -->
            <div class="form-group">
                <label for="newPassword">Change New Password</label>
                <div style="position: relative;">
                    <input type="password" name="newPassword" id="newPassword" required
                        placeholder="Enter New Password"
                        style="width: 100%; padding: 12px 45px 12px 12px; border: 1px solid #ccc; border-radius: 8px; font-size: 15px; background: rgba(255,255,255,0.8);">
                    <i class="fas fa-eye" id="toggletNew" onclick="togglePassword('newPassword')"
                        style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #777; z-index: 10;"></i>
                </div>
            </div>

            <!-- Sahkan Kata Laluan Baharu -->
            <div class="form-group">
                <label for="confirmPassword">Confirm Password</label>
                <div style="position: relative;">
                    <input type="password" name="confirmPassword" id="confirmPassword" required
                        placeholder="Confirm Password"
                        style="width: 100%; padding: 12px 45px 12px 12px; border: 1px solid #ccc; border-radius: 8px; font-size: 15px; background: rgba(255,255,255,0.8);">
                    <i class="fas fa-eye" id="toggleConfirm" onclick="togglePassword('confirmPassword')"
                        style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #777; z-index: 10;"></i>
                </div>
            </div>

            <button type="submit">Update Password</button>
            {!! $message !!}
        </form>

        <div class="back-link">
            <a href="/">← Back to Home Page</a>
        </div>
    </div>


    <script>
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const toggleIcon = document.getElementById('toggle' + fieldId.charAt(0).toUpperCase() + fieldId.slice(1));

            if (field.type === 'password') {
                field.type = 'text';
                toggleIcon.className = 'fas fa-eye-slash';
            } else {
                field.type = 'password';
                toggleIcon.className = 'fas fa-eye';
            }
        }
    </script>
    <footer>
        Copyright &copy; {{ date('Y') }} SMA Lughatul Quran
    </footer>
</body>

</html>
