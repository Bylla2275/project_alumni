<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <title>Message</title>
  <style>
    body {
      background: #333;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
      font-family: 'Poppins', sans-serif;
    }
    .alert-box {
      background: #1a1a1a;
      color: white;
      padding: 25px 40px;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.5);
      text-align: center;
      max-width: 400px;
    }
    .alert-box h3 {
      margin-top: 0;
      font-size: 18px;
      color: #aaa;
    }
    .alert-box p {
      margin: 15px 0;
      font-size: 16px;
    }
    .btn-ok {
      background: #6c757d;
      color: white;
      border: none;
      padding: 8px 20px;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 600;
      transition: 0.3s;
    }
    .btn-ok:hover {
      background: #555;
    }
  </style>
</head>
<body>
  <div class="alert-box">
    <h3>{{ parse_url(url()->current(), PHP_URL_HOST) }} says</h3>
    <p>{{ $message }}</p>
    <button class="btn-ok" onclick="window.location.href='{{ $redirectUrl }}'">OK</button>
  </div>

  <script>
    setTimeout(() => {
      window.location.href = '{{ $redirectUrl }}';
    }, 2000);
  </script>
</body>
</html>
