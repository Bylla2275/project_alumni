<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <title>Counseling Application List</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            margin: 0;
            color: #333;
            background: url('{{ asset('background.jpg') }}') no-repeat center center fixed;
            background-size: cover;
        }

        header {
            background: #006400;
            color: white;
            text-align: center;
            padding: 20px;
            font-size: 24px;
            font-weight: bold;
        }

        .container {
            max-width: 1000px;
            margin: 40px auto;
            background: rgba(255, 255, 255, 0.7);
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            padding: 30px;
        }

        h2 {
            text-align: center;
            color: #006400;
            margin-bottom: 25px;
            font-size: 22px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 12px 15px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #006400;
            color: #fff;
            text-transform: uppercase;
        }

        tr:hover {
            background-color: #f1f1f1;
            transition: 0.2s;
        }

        .status {
            font-weight: 600;
            border-radius: 8px;
            padding: 6px 10px;
            display: inline-block;
        }

        .status.menunggu {
            background: #fff8d1;
            color: #9c8500;
        }

        .status.diluluskan {
            background: #c8f7c5;
            color: #1b5e20;
        }

        .status.ditolak {
            background: #ffc6c6;
            color: #b71c1c;
        }

        .btn {
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            padding: 6px 12px;
            margin: 3px;
        }

        .btn-view {
            background: #2e7d32;
            color: white;
        }

        .btn-view:hover {
            background: #43a047;
        }

        .btn-approve {
            background: #00796b;
            color: white;
        }

        .btn-approve:hover {
            background: #26a69a;
        }

        .btn-reject {
            background: #c62828;
            color: white;
        }

        .btn-reject:hover {
            background: #e53935;
        }

        .download-btn {
            display: inline-block;
            margin-bottom: 20px;
            padding: 12px 25px;
            background: #00796b;
            color: white;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
        }

        .download-btn:hover {
            background: #26a69a;
        }

        footer {
            text-align: center;
            background: #006400;
            color: white;
            padding: 15px;
            margin-top: 40px;
            font-size: 14px;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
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
        📋 Counseling Application List
    </header>

    <div class="container">

        @if (session('success'))
            <div style="background:#d4edda;color:#155724;padding:10px;border-radius:8px;margin-bottom:10px;">
                {{ session('success') }}
            </div>
        @endif

        <h2>{{ $user['role'] === 'admin' ? 'Manage Counseling Applications' : 'Your Application Status' }}</h2>
        @if ($user['role'] === 'admin')
            <div style="text-align:center;">
                <button class="download-btn" onclick="downloadCSV()">⬇ Download List</button>
            </div>
        @endif

        <table id="permohonanTable">
            <tr>
                <th>Name</th>
                <th>Title</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            @if ($permohonan->isNotEmpty())
                @foreach ($permohonan as $row)
                    <tr data-id="{{ $row->id }}">
                        <td>{{ htmlspecialchars($row->nama_pelajar) }}</td>
                        <td>{{ htmlspecialchars($row->tajuk) }}</td>
                        <td>
                            <span
                                class="status {{ strtolower($row->status) }}">{{ htmlspecialchars($row->status ?? 'Waiting') }}</span>
                        </td>
                        <td>
                            <a href="{{ url('/kaunseling/butiran/' . $row->id) }}" class="btn btn-view">🔍 See</a>
                            @if ($user['role'] === 'admin')
                                <button class="btn btn-approve"
                                    onclick="updateStatus({{ $row->id }}, 'Approve')">✅ Approve</button>
                                <button class="btn btn-reject" onclick="updateStatus({{ $row->id }}, 'Reject')">❌
                                    Reject</button>
                            @endif
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="4">No applications at this time.</td>
                </tr>
            @endif
        </table>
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
    <br>
    <br>
    <br>



    <footer>
        Copyright &copy; {{ date('Y') }} SMA Lughatul Quran
    </footer>

    <script>
        async function updateStatus(id, status) {
            const confirmMsg = confirm(`Are you sure you want to ${status.toLowerCase()} this application?`);
            if (!confirmMsg) return;

            const formData = new FormData();
            formData.append('id', id);
            formData.append('status', status);
            formData.append('_token', '{{ csrf_token() }}'); // ✅ Wajib untuk POST dalam Laravel

            const response = await fetch('{{ route('kaunseling.update.status') }}', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                alert("✅ Status successfully updated!");
                location.reload();
            } else {
                alert("❌ Error: " + result.message);
            }
        }

        function downloadCSV() {
            let csv = [];
            csv.push(['Nama', 'Tajuk', 'Status'].join(","));

            const rows = document.querySelectorAll("#permohonanTable tr:not(:first-child)");
            rows.forEach(row => {
                const nama = row.querySelector("td:nth-child(1)").innerText.replace(/,/g, ";");
                const tajuk = row.querySelector("td:nth-child(2)").innerText.replace(/,/g, ";");
                const status = row.querySelector("td:nth-child(3)").innerText.replace(/,/g, ";");
                csv.push([nama, tajuk, status].join(","));
            });

            const csvFile = new Blob([csv.join("\n")], {
                type: "text/csv"
            });
            const downloadLink = document.createElement("a");
            downloadLink.download = "senarai_permohonan.csv";
            downloadLink.href = window.URL.createObjectURL(csvFile);
            downloadLink.style.display = "none";
            document.body.appendChild(downloadLink);
            downloadLink.click();
            document.body.removeChild(downloadLink);
        }
    </script>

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
