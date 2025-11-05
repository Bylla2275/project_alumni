<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <title>Alumni List</title>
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

        .search-bar {
            text-align: center;
            margin-top: 20px;
        }

        .search-bar input[type="text"] {
            padding: 8px 12px;
            width: 250px;
            border: 1px solid #aaa;
            border-radius: 6px;
            font-size: 14px;
        }

        .search-bar button {
            padding: 8px 14px;
            background: #2e7d32;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            cursor: pointer;
        }

        .search-bar button:hover {
            background: #1b5e20;
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            padding: 0 20px;
        }

        .card {
            background: rgba(255, 255, 255, 0.7);
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
            text-align: center;
            padding: 20px;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .card:hover {
            transform: scale(1.04);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.25);
        }

        .card h3 {
            margin: 10px 0 5px;
            font-size: 18px;
            color: #004d00;
            font-weight: 600;
        }

        .card p {
            margin: 4px 0;
            color: #388e3c;
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            margin: 8px 4px;
            text-decoration: none;
            background: #2e7d32;
            color: white;
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 14px;
        }

        .btn:hover {
            background: #1b5e20;
        }

        .delete-btn {
            background: #d32f2f;
        }

        .delete-btn:hover {
            background: #b71c1c;
        }

        .no-data {
            text-align: center;
            margin-top: 50px;
            color: #555;
            font-size: 16px;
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
    <script>
        function confirmDelete(id) {
            if (confirm("Adakah anda pasti mahu padam rekod ini?")) {
                document.getElementById('delete-form-' + id).submit();
            }
        }
    </script>
</head>

<body>

    <header>
         <button class="back-btn" onclick="window.location.href='{{ url('/') }}'">← Back</button>
        🎓 Alumni List
    </header>

    <!-- 🔍 Kotak carian -->
    <div class="search-bar">
        <form method="GET" action="{{ route('kaunseling.senarai') }}">
            <input type="text" name="search" placeholder="Search name..." value="{{ htmlspecialchars($search) }}">
            <button type="submit">Search</button>
        </form>
    </div>

    <div class="container">
        @if ($alumniList->isNotEmpty())
            @foreach ($alumniList as $row)
                <div class="card">
                    <h3>{{ htmlspecialchars($row->fullname) }}</h3>
                    <p><strong>Jobs:</strong> {{ htmlspecialchars($row->pekerjaan ?: '-') }}</p>
                    <p><strong>Position:</strong> {{ htmlspecialchars($row->jawatan ?: '-') }}</p>
                    <p><strong>Email:</strong> {{ htmlspecialchars($row->email ?: '-') }}</p>

                    <a href="{{ route('kaunseling.profile', $row->id) }}" class="btn">View Profile</a>

                    @if (in_array($role, ['admin', 'kaunselor']))
                        <!-- Form untuk delete (POST) -->
                        <form id="delete-form-{{ $row->id }}" method="POST"
                            action="{{ route('kaunseling.senarai.delete', $row->id) }}" style="display:none;">
                            @csrf
                        </form>
                        <a href="#" onclick="confirmDelete({{ $row->id }})" class="btn delete-btn">Delete</a>
                    @endif
                </div>
            @endforeach
        @else
            <div class="no-data">
                No data found {!! $search ? "untuk carian '<b>" . htmlspecialchars($search) . "</b>'" : 'buat masa ini' !!}.
            </div>
        @endif
    </div>
    <!-- Papar alert jika ada flash message -->
    @if (session('success'))
        <script>
            alert("{{ session('success') }}");
        </script>
    @endif
    @if (session('error'))
        <script>
            alert("{{ session('error') }}");
        </script>
    @endif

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
