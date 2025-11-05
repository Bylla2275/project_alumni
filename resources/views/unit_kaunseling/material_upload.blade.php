<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <title>Material Upload - Counseling Unit</title>
    <style>
        html,
        body {
            height: 100%;
            margin: 0;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: url('{{ asset('background.jpg') }}') no-repeat center center fixed;
            background-size: cover;
            color: #333;
        }

        header {
            background: #33691e;
            color: white;
            text-align: center;
            padding: 20px;
            font-size: 24px;
        }

        form {
            max-width: 700px;
            margin: 40px auto;
            background: rgba(255, 255, 255, 0.7);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        input,
        textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        button {
            background: #2e7d32;
            color: white;
            border: none;
            padding: 10px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
        }

        button:hover {
            background: #1b5e20;
        }

        .msg {
            text-align: center;
            color: #2e7d32;
            margin-bottom: 15px;
            font-weight: bold;
        }

        .back-btn2 {
            display: block;
            width: fit-content;
            margin: 20px auto;
            text-decoration: none;
            background: #2e7d32;
            color: white;
            padding: 10px 18px;
            border-radius: 6px;
            text-align: center;
        }

        .back-btn2:hover {
            background: #1b5e20;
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
        <button class="back-btn1" onclick="window.location.href='{{ url('/') }}'">← Back</button>
        📁 Upload Material (Counseling Unit)
    </header>

    @if ($message)
        <p class="msg">{{ $message }}</p>
    @endif

    <form method="POST" action="{{ route('unit_kaunseling.bahan.simpan') }}" enctype="multipart/form-data">
        @csrf

        <label>📘 Material Title:</label>
        <input type="text" name="nama_bahan" required>

        <label>📝 Description (optional):</label>
        <textarea name="description" rows="4" placeholder="State a description or note about this material...">{{ old('description') }}</textarea>

        <label> Choose File:</label>
        <input type="file" name="fail" required>

        <button type="submit">Upload</button>
        <a href="{{ route('unit_kaunseling.material_list') }}" class="back-btn2">📄 View All Materials</a>
    </form>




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
    <footer>
        Copyright &copy; {{ date('Y') }} SMA Lughatul Quran
    </footer>
</body>

</html>
