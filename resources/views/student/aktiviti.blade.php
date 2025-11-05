<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alumni Activity (Student)</title>
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <style>
        body {
            background: url('{{ asset('background.jpg') }}') no-repeat center center fixed;
            /* Gambar background */
            background-size: cover;
            font-family: "Poppins", sans-serif;
            text-align: center;
            padding: 20px;
            margin: 0;
        }

        header {
            background: rgba(0, 100, 0, 0.9);
            color: white;
            font-size: 24px;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 30px;
            position: relative;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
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

        .container {
            max-width: 800px;
            margin: auto;
            background: rgba(255, 255, 255, 0.6);
            /* lut-sinar container utama */
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 4px 25px rgba(0, 0, 0, 0.25);
            backdrop-filter: blur(4px);
        }

        .card {
            background: rgba(255, 255, 255, 0.6);
            /* lut-sinar */
            border-radius: 14px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin-bottom: 25px;
            text-align: left;
            backdrop-filter: blur(3px);
        }

        .card img.post-image {
            width: 100%;
            border-radius: 10px;
            margin-top: 10px;
        }

        .search-box {
            margin-bottom: 20px;
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 15px;
        }

        .comment-box {
            margin-top: 15px;
        }

        .comment {
            background: rgba(230, 255, 230, 0.9);
            padding: 8px;
            border-radius: 6px;
            margin-top: 5px;
        }

        .comment img {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            margin-right: 8px;
            vertical-align: middle;
        }

        .add-comment {
            margin-top: 10px;
        }

        .add-comment input {
            width: 75%;
            padding: 8px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        .add-comment button {
            padding: 8px 12px;
            background: #006400;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .add-comment button:hover {
            background: #004d00;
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
         <button class="back-btn" onclick="window.location.href='{{ url('/') }}'">← Back</button>
        Alumni Activity (Student)
    </header>

    <div class="container">

        <input type="text" class="search-box" placeholder="🔍 Search name or text..."
            value="{{ request('search') }}"
            onkeyup="if(event.key==='Enter'){ window.location='{{ route('student.aktiviti') }}?search='+encodeURIComponent(this.value) }">

        @foreach ($statements as $s)
            <div class="card">
                <div style="display:flex; align-items:center; gap:10px;">
                    <img src="{{ $s->user->image ? asset($s->user->image) : asset('uploads/default.png') }}"
                        alt="Profile" style="width:45px; height:45px; border-radius:50%; object-fit:cover;">
                    <div>
                        <h3 style="margin:0; color:#004d00;">{{ htmlspecialchars($s->user->fullname) }}</h3>
                        <p style="color:gray; font-size:13px; margin:0;">
                            {{ \Carbon\Carbon::parse($s->created_at)->format('d/m/Y H:i') }}</p>
                    </div>
                </div>

                <p style="margin-top:10px;">{!! nl2br(e($s->text)) !!}</p>

                @if ($s->image)
                    <img class="post-image" src="{{ asset($s->image) }}" alt="Imej">
                @endif

                <div class="comment-box">
                    <h4 style="color:#006400;">Comment:</h4>
                    @foreach ($s->comments as $c)
                        <div class="comment">
                            <img src="{{ $c->user->image ? asset($c->user->image) : asset('uploads/default.png') }}"
                                alt="Profile">
                            <strong>{{ htmlspecialchars($c->user->fullname) }}:</strong>
                            {{ htmlspecialchars($c->comment) }}<br>
                            <small
                                style="color:#555;">{{ \Carbon\Carbon::parse($c->created_at)->format('d/m/Y H:i') }}</small>
                        </div>
                    @endforeach
                </div>

                <form method="POST" class="add-comment" action="{{ route('student.aktiviti.comment') }}">
                    @csrf
                    <input type="hidden" name="statement_id" value="{{ $s->id }}">
                    <input type="text" name="comment" placeholder="Type your comment..." required>
                    <button type="submit">Send</button>
                </form>
            </div>
        @endforeach
    </div>

    <!-- 💬 Chatbase AI Integration -->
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
                    get(t, p) {
                        if (p === "q") {
                            return t.q
                        }
                        return (...a) => t(p, ...a)
                    }
                });
            }
            const onLoad = function() {
                const script = document.createElement("script");
                script.src = "https://www.chatbase.co/embed.min.js";
                script.id = "l7vwUtP1NoJNQaF-XMfdb";
                script.domain = "www.chatbase.co";
                document.body.appendChild(script);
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
