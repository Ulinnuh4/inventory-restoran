<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login — Inventory Restoran</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js']) 

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
        }
        .auth-wrapper { width: 100%; max-width: 460px; padding: 16px; }
        .auth-brand {
            text-align: center;
            color: #fff;
            margin-bottom: 24px;
        }
        .auth-brand i { color: #e07b39; font-size: 2.5rem; }
        .card { border: none; border-radius: 16px; box-shadow: 0 10px 40px rgba(0,0,0,.2); }
        .btn-primary {
            background: #e07b39; border-color: #e07b39;
        }
        .btn-primary:hover { background: #c9662a; border-color: #c9662a; }
        a { color: #2e9e5b; }
    </style>
</head>
<body>
    <main class="auth-page">
        @yield('content')
    </main>
</body>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>