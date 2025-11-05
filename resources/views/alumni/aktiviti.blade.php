<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alumni Activity</title>
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <style>
        body {
            background: url('{{ asset('background.jpg') }}') no-repeat center center fixed;
            background-size: cover;
            font-family: "Poppins", sans-serif;
            text-align: center;
            padding: 20px;
        }

        header {
            background: rgba(0, 100, 0, 0.9);
            color: white;
            font-size: 24px;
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

        .container {
            max-width: 750px;
            margin: auto;
            background: rgba(255, 255, 255, 0.7);
            border-radius: 16px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
            padding: 25px;
        }

        .card {
            background: rgba(255, 255, 255, 0.85);
            border-radius: 14px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin-bottom: 25px;
            text-align: left;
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
        }

        .comment-box {
            margin-top: 15px;
        }

        .comment {
            background: #f2fef0;
            padding: 8px;
            border-radius: 6px;
            margin-top: 5px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .comment img {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            object-fit: cover;
        }

        .add-comment input {
            width: 80%;
            padding: 6px;
        }

        .add-comment button {
            padding: 6px 10px;
            background: #006400;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .btn-add {
            position: fixed;
            bottom: 100px;
            right: 25px;
            background: #006400;
            color: white;
            border: none;
            border-radius: 50%;
            width: 55px;
            height: 55px;
            font-size: 28px;
            cursor: pointer;
            z-index: 9999;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
        }

        .modal-content {
            background: white;
            width: 400px;
            margin: 10% auto;
            padding: 20px;
            border-radius: 10px;
        }

        .modal-content h3 {
            margin-bottom: 10px;
        }

        .modal-content input,
        .modal-content textarea {
            width: 100%;
            margin-bottom: 10px;
            padding: 8px;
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
        Alumni Activity(Alumni)
        <button class="back-btn" onclick="window.location.href='{{ url('/') }}'">← Back</button>
    </header>

    <div class="container">

        <input type="text" class="search-box" placeholder="🔍 Search by name or subject..."
            value="{{ request('search') }}"
            onkeyup="if(event.key==='Enter'){ window.location='{{ route('alumni.aktiviti') }}?search='+encodeURIComponent(this.value) }">

        @foreach ($statements as $s)
            <div class="card">
                <div style="display:flex; align-items:center; gap:10px;">
                    <img src="{{ $s->user && $s->user->image ? asset($s->user->image) : asset('uploads/default.png') }}"
                        alt="Profile" style="width:45px; height:45px; border-radius:50%;">
                    <div>
                        <h3>{{ htmlspecialchars($s->user->fullname) }}</h3>
                        <p style="color:gray; font-size:13px;">
                            {{ \Carbon\Carbon::parse($s->created_at)->format('d/m/Y H:i') }}</p>
                    </div>
                </div>

                <p style="margin-top:10px;">{!! nl2br(e($s->text)) !!}</p>

                @if ($s->image)
                    <img class="post-image" src="{{ asset($s->image) }}" alt="Imej">
                @endif

                @forelse($s->comments as $c)
                    <div class="comment">
                        <img src="{{ $c->user?->image ? asset($c->user->image) : asset('uploads/default.png') }}"
                            alt="Profile" style="width:30px; height:30px; border-radius:50%; object-fit:cover;">
                        <div>
                            <strong>{{ htmlspecialchars($c->user?->fullname ?? 'Pengguna') }}:</strong>
                            {{ htmlspecialchars($c->comment) }}<br>
                            <small>{{ \Carbon\Carbon::parse($c->created_at)->format('d/m/Y H:i') }}</small>
                        </div>
                    </div>
                @empty
                    <p><em>No comment.</em></p>
                @endforelse

                <form method="POST" class="add-comment" action="{{ route('alumni.aktiviti.comment') }}">
                    @csrf
                    <input type="hidden" name="statement_id" value="{{ $s->id }}">
                    <input type="text" name="comment" placeholder="Write your comment.." required>
                    <button type="submit">Send</button>
                </form>
            </div>
        @endforeach
    </div>

    <!-- 🟢 Butang Tambah Statement -->
    <button class="btn-add" onclick="document.getElementById('addModal').style.display='block'">+</button>

    <!-- Modal Tambah Statement -->
    <div id="addModal" class="modal">
        <div class="modal-content">
            <h3>Add Statement</h3>
            <form method="POST" enctype="multipart/form-data" action="{{ route('alumni.aktiviti.statement') }}">
                @csrf
                <textarea name="text" placeholder="Write your statement..." required></textarea>
                <input type="file" name="image" accept="image/*">
                <button type="submit"
                    style="background:#006400; color:white; border:none; padding:10px; border-radius:8px;">Save</button>
               <button type="button" onclick="window.location.href='{{ route('alumni.aktiviti') }}'" style="margin-left:10px;">Cancel</button>
            </form>
        </div>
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
    <footer>
        Copyright &copy; {{ date('Y') }} SMA Lughatul Quran
    </footer>
</body>

</html>
