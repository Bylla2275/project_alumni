<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <title>Counseling Unit - SMA Lughatul Quran</title>
    <style>
        * {
            font-family: 'Poppins', sans-serif;
            box-sizing: border-box;
        }

        html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100%;
            background: url('{{ asset('background.jpg') }}') no-repeat center center fixed;
            background-size: cover;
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
            max-width: 900px;
            margin: 40px auto;
            background: rgba(255, 255, 255, 0.7);
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            padding: 30px;
            text-align: center;
            flex: 1;
        }

        h2 {
            color: #004d00;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            margin: 10px;
            padding: 15px 25px;
            background: #006400;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn:hover {
            background: #228B22;
            transform: scale(1.05);
        }

        footer {
            text-align: center;
            background: #004d00;
            color: white;
            padding: 10px;
            font-size: 14px;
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
    </style>
</head>

<body>

    <header>
        <button class="back-btn1" onclick="window.location.href='{{ url('/') }}'">← Back</button>
        🌿 Unit Counseling SMA Lughatul Quran
    </header>

    <div class="container">
        <h2>Welcome, {{ htmlspecialchars($user['name']) }}!</h2>
        <p>Select the action you want to take below:</p>

        @if ($user['role'] === 'admin')
            <!-- 👩‍💼 Admin boleh urus semua permohonan -->
            <a class="btn" href="{{ url('/kaunseling/index') }}">📋 Manage Counseling List</a>
        @else
            <!-- 👨‍🎓 Pelajar / Alumni -->
            <a href="{{ route('kaunseling.borang') }}" class="btn btn-success">Request Counseling</a>
            <a href="{{ route('kaunseling.index') }}" class="btn btn-success">📊 Check Application Status</a>
        @endif
    </div>

    <footer>
        Copyright &copy; {{ date('Y') }} SMA Lughatul Quran
    </footer>

    <!-- Chatbase Embed Script -->
    <script>
        (function() {
            if (!window.chatbase || window.chatbase("getState") !== "initialized") {
                window.chatbase = (...arguments) => {
                    if (!window.chatbase.q) {
                        window.chatbase.q = []
                    }
                    window.chatbase.q.push(arguments)
                };
                window.chatbase = new Proxy(window.chatbase, {
                    get(target, prop) {
                        if (prop === "q") {
                            return target.q
                        }
                        return (...args) => target(prop, ...args)
                    }
                })
            }
            const onLoad = function() {
                const script = document.createElement("script");
                script.src = "https://www.chatbase.co/embed.min.js  ";
                script.id = "l7vwUtP1NoJNQaF-XMfdb";
                script.domain = "www.chatbase.co";
                document.body.appendChild(script)
            };
            if (document.readyState === "complete") {
                onLoad()
            } else {
                window.addEventListener("load", onLoad)
            }
        })();
    </script>

</body>

</html>
