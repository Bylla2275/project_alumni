<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <title>Profile Alumni</title>
    <style>
        body {
            background: linear-gradient(to bottom right, #e8f5e9, #c8e6c9);
            font-family: 'Poppins', sans-serif;
            text-align: center;
            margin: 0;
        }

        body {
            background: url('{{ asset('background.jpg') }}') no-repeat center center fixed;
            background-size: cover;
        }

        header {
            background-color: #004d00;
            color: white;
            text-align: center;
            padding: 20px;
            font-size: 24px;
            font-weight: 600;
            letter-spacing: 1px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }

        .profile-card {
            max-width: 500px;
            background: white;
            margin: 50px auto;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        h2 {
            color: #004d00;
            margin-top: 10px;
        }

        p {
            color: #333;
            margin: 6px 0;
        }

        .back-btn {
            position: absolute;
            left: 20px;
            top: 15px;
            background: #fff;
            color: #006400;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
        }

        .back-btn:hover {
            background: #e6ffe6;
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
</head>

<body>

    <header>
        <button class="back-btn" onclick="window.location.href='{{ route('kaunseling.senarai') }}'">← Back</button>
        Alumni Profile
    </header>

    <div class="profile-card">
        <h2>{{ htmlspecialchars($user->fullname) }}</h2>
        <p><strong>Email:</strong> {{ htmlspecialchars($user->email) }}</p>
        <p><strong>Jobs:</strong> {{ htmlspecialchars($user->pekerjaan ?: '-') }}</p>
        <p><strong>Position:</strong> {{ htmlspecialchars($user->jawatan ?: '-') }}</p>
        <p><strong>Target:</strong> {{ htmlspecialchars($user->target ?: '-') }}</p>
    </div>
    <footer>
        Copyright &copy; {{ date('Y') }} SMA Lughatul Quran
    </footer>
</body>

</html>
