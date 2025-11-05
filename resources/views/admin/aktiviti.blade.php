<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <title>Alumni Activity - Admin</title>
    <style>
        body {
            background: url('{{ asset('background.jpg') }}') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Poppins', sans-serif;
            padding: 20px;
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
            max-width: 850px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.7);
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        }

        .search-box {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
        }

        .search-box input {
            width: 70%;
            padding: 10px;
            border-radius: 8px 0 0 8px;
            border: 1px solid #ccc;
        }

        .search-box button {
            background: #006400;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 0 8px 8px 0;
            cursor: pointer;
            font-weight: 600;
        }

        .search-box button:hover {
            background: #004d00;
        }

        .statement {
            background: rgba(255, 255, 255, 0.85);
            border-radius: 14px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 25px;
            overflow: hidden;
            padding: 20px;
        }

        .profile-row {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 10px;
        }

        .profile-row img {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #006400;
        }

        .profile-row h4 {
            margin: 0;
            color: #006400;
            font-size: 18px;
        }

        .profile-row .date {
            font-size: 13px;
            color: #777;
        }

        .statement-text {
            color: #333;
            line-height: 1.6;
            text-align: justify;
            margin-top: 10px;
        }

        .statement-img {
            width: 100%;
            border-radius: 10px;
            margin-top: 10px;
        }

        .comment-box {
            margin-top: 15px;
            background: #f9fff8;
            border-radius: 8px;
            padding: 10px 15px;
        }

        .comment {
            background: #eefbe8;
            padding: 10px;
            border-radius: 6px;
            margin-top: 8px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            position: relative;
        }

        .comment img {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #4CAF50;
        }

        .comment strong {
            color: #006400;
        }

        .comment small {
            display: block;
            color: #777;
            font-size: 12px;
            margin-top: 3px;
        }

        .btn-delete-comment {
            position: absolute;
            right: 8px;
            top: 8px;
            background: #e74c3c;
            color: white;
            border: none;
            border-radius: 6px;
            padding: 4px 8px;
            font-size: 12px;
            cursor: pointer;
        }

        .btn-delete-comment:hover {
            background: #c0392b;
        }

        .btn-delete-statement {
            background: #c0392b;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            margin: 15px auto 0;
            display: block;
        }

        .btn-delete-statement:hover {
            background: #a93226;
        }

        p.no-data {
            text-align: center;
            color: #555;
            font-weight: 500;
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
        Alumni Activity (Admin)
    </header>

    <div class="container">

        <div class="container">
            <form class="search-box" method="GET" action="{{ route('admin.aktiviti') }}">
                <input type="text" name="search" placeholder="Search name or text..."
                    value="{{ htmlspecialchars($search ?? '') }}">
                <button type="submit">Search</button>
            </form>

            @if ($statements->isNotEmpty())
                @foreach ($statements as $s)
                    <div class="statement">
                        <div class="profile-row">
                            <img src="{{ $s->user->image ? asset($s->user->image) : asset('uploads/default.png') }}"
                                alt="Profile">
                            <div>
                                <h4>{{ htmlspecialchars($s->user->fullname) }}</h4>
                                <p class="date">{{ \Carbon\Carbon::parse($s->created_at)->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>

                        <p class="statement-text">{!! nl2br(e($s->text)) !!}</p>

                        @if ($s->image)
                            <img src="{{ asset($s->image) }}" class="statement-img" alt="Imej Statement">
                        @endif

                        <!-- Komen -->
                        <div class="comment-box">
                            <h5>Comments:</h5>
                            @forelse ($s->comments as $c)
                                <div class="comment">
                                    <img src="{{ $c->user->image ? asset($c->user->image) : asset('uploads/default.png') }}"
                                        alt="Profile">
                                    <div>
                                        <strong>{{ htmlspecialchars($c->user->fullname) }}</strong>
                                        <p>{{ htmlspecialchars($c->comment) }}</p>
                                        <small>{{ \Carbon\Carbon::parse($c->created_at)->format('d/m/Y H:i') }}</small>
                                    </div>

                                    <!-- Delete Comment -->
                                    <form method="POST" action="{{ route('comment.delete') }}"
                                        style="display:inline;">
                                        @csrf
                                        <input type="hidden" name="comment_id" value="{{ $c->id }}">
                                        <button type="submit" class="btn-delete-comment"
                                            onclick="return confirm('Delete this comment?')">Delete</button>
                                    </form>
                                </div>
                            @empty
                                <p class="no-data">No Comments.</p>
                            @endforelse
                        </div>

                        <!-- Delete Statement (di luar komen) -->
                        <form method="POST" action="{{ route('statement.delete') }}"
                            style="text-align: center; margin-top: 10px;">
                            @csrf
                            <input type="hidden" name="id" value="{{ $s->id }}">
                            <button type="submit" class="btn-delete-statement"
                                onclick="return confirm('Delete this statement?')">Delete Statement</button>
                        </form>
                    </div>
                @endforeach
            @else
                <p class="no-data">Data not found.</p>
            @endif
        </div> <!-- Tutup container di sini -->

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
                    script.src = "https://www.chatbase.co/embed.min.js";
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


    </div>
    <footer>
        Copyright &copy; {{ date('Y') }} SMA Lughatul Quran
    </footer>
</body>

</html>
