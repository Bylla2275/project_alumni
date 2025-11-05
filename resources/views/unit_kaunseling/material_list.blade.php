<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <title>Material List - Counseling Unit</title>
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
            background: rgba(0, 100, 0, 0.9);
            color: white;
            font-size: 24px;
            font-weight: bold;
            text-align: center;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 30px;
            position: relative;
        }

        .container {
            max-width: 900px;
            margin: 30px auto;
            background: rgba(255, 255, 255, 0.7);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }

        .item {
            border-bottom: 1px solid #ccc;
            padding: 15px 0;
        }

        .item:last-child {
            border-bottom: none;
        }

        .item h3 {
            margin: 0;
            color: #1b5e20;
        }

        .item p {
            margin: 5px 0;
        }

        a.download-btn,
        a.delete-btn {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
            margin-right: 5px;
        }

        a.download-btn {
            background: #2e7d32;
            color: white;
        }

        a.download-btn:hover {
            background: #1b5e20;
        }

        /* Untuk button padam */
        button.delete-btn {
            background: #c62828;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
        }

        button.delete-btn:hover {
            background: #8e0000;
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
        Material List Counselingn Unit
    </header>

    <div class="container">
        @if ($bahan_kaunseling->isNotEmpty())
            @foreach ($bahan_kaunseling as $row)
                <div class="item">

                    <h3>{{ htmlspecialchars($row->title) }}</h3>
                    <p><strong>Uploaded By:</strong> {{ $row->uploaded_by ?? 'TIADA NILAI' }}</p>
                    <p><strong>Description:</strong>{{ htmlspecialchars($row->description) }}</p>
                    <a href="{{ asset($row->file_path) }}" class="download-btn" target="_blank">📥 Download:
                        {{ basename($row->file_path) }} </a>
                    @if ($user['role'] === 'admin')
                        <!-- Form untuk delete (POST) -->
                        <form method="POST" action="{{ route('unit_kaunseling.material_list.delete', $row->id) }}"
                            style="display:inline;">
                            @csrf
                            <button type="submit" class="delete-btn"
                                onclick="return confirm('Delete this material?')">🗑
                                Delete</button>
                        </form>
                    @endif
                </div>
            @endforeach
        @else
            <p style="text-align:center; margin:20px 0;">No materials uploaded so far.</p>
        @endif

        @if ($user['role'] === 'admin')
            <a href="{{ route('unit_kaunseling.bahan.upload') }}" class="back-btn2">⬆ Upload New</a>
        @endif
    </div>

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
