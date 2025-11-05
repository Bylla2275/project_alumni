<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <title>Counseling Application Details</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        body {
            background: url('{{ asset('background.jpg') }}') no-repeat center center fixed;
            background-size: cover;
            color: #333;
        }

        header {
            background-color: #006400;
            color: white;
            text-align: center;
            padding: 20px;
            font-size: 24px;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }

        .container {
            width: 80%;
            max-width: 800px;
            background: rgba(255, 255, 255, 0.7);
            margin: 40px auto;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            animation: fadeIn 0.5s ease-in-out;
        }

        h2 {
            text-align: center;
            color: #004d00;
            margin-bottom: 30px;
        }

        p {
            font-size: 16px;
            line-height: 1.6;
            margin: 10px 0;
        }

        strong {
            color: #004d00;
        }

        .back-btn1 {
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

        .back-btn1:hover {
            background: #e6ffe6;
        }


        .not-found {
            text-align: center;
            color: #555;
            font-size: 18px;
        }

        footer {
            text-align: center;
            background: #004d00;
            color: white;
            padding: 15px;
            margin-top: 40px;
            font-size: 14px;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>

    <header>
        <button class="back-btn1" onclick="window.location.href='{{ route('kaunseling.index') }}'">← Back</button>
        📄 Counseling Application Details
    </header>

    <div class="container">
        @if ($permohonan)
            <h2>Application Information</h2>
            <p><strong>Name:</strong> {{ htmlspecialchars($permohonan->nama_pelajar) }}</p>
            <p><strong>Title:</strong> {{ htmlspecialchars($permohonan->tajuk) }}</p>
            <p><strong>About:</strong> {!! nl2br(htmlspecialchars($permohonan->perkara)) !!}</p>
            <p><strong>Status:</strong> {{ htmlspecialchars($permohonan->status) }}</p>
        @else
            <p class="not-found">❌ Application not found.</p>
            <div style="text-align:center;">
        @endif
    </div>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>

    <footer>
        Copyright &copy; {{ date('Y') }} SMA Lughatul Quran
    </footer>

</body>

</html>
