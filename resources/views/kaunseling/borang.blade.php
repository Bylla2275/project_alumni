<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <title>Counseling Application Form- SMA Lughatul Quran</title>
    <style>
        * {
            font-family: 'Poppins', sans-serif;
            box-sizing: border-box;
        }

        body {
            background: url('{{ asset('background.jpg') }}') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            padding: 0;
        }

        header {
            background: #006400;
            color: white;
            padding: 20px;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
        }

        .container {
            max-width: 700px;
            margin: 40px auto;
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            padding: 30px;
        }

        h2 {
            color: #004d00;
            text-align: center;
            margin-bottom: 25px;
        }

        label {
            font-weight: bold;
            color: #004d00;
            display: block;
            margin-top: 10px;
        }

        input,
        textarea {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            margin-top: 5px;
            font-size: 15px;
        }

        textarea {
            resize: vertical;
        }

        .btn {
            display: block;
            width: 100%;
            margin-top: 25px;
            background: #006400;
            color: white;
            border: none;
            padding: 12px;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
            font-size: 16px;

        }

       .btn:hover {
            background: #228B22;
            transform: scale(1.03);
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

        footer {
            text-align: center;
            background: #004d00;
            color: white;
            padding: 10px;
            margin-top: 40px;
            font-size: 14px;
        }
    </style>
</head>

<body>

    <header>
        <button class="back-btn1" onclick="window.location.href='{{ route('unit_kaunseling') }}'">← Back</button>
        📝 Counseling Application Form
    </header>

    <div class="container">
        <h2>Fill in the Application Information</h2>
        @if (session('success'))
            <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 8px; margin-bottom: 15px;">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 8px; margin-bottom: 15px;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('kaunseling.borang.simpan') }}" method="POST">
            @csrf
            <label>Full Name:</label>
            <input type="text" name="nama_pelajar" value="{{ old('nama_pelajar', $user['fullname']) }}" readonly>
            <label>Application Title:</label>
            <input type="text" name="tajuk" placeholder="Example: Academic Problems" required>
            <label>Matter / Issue:</label>
            <textarea name="perkara" rows="4" placeholder="State the matter or issue you want to discuss...." required></textarea>

            <button class="btn btn-success-submit">Submit Application</button>
        </form>


    </div>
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
