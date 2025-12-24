<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SmartFlood Bandung')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        header {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 30px 0;
            margin-bottom: 30px;
        }
        footer {
            background: rgba(0, 0, 0, 0.2);
            color: white;
            padding: 20px 0;
            margin-top: 50px;
        }
    </style>
    @yield('styles')
</head>
<body>

    @include('partials.navbar')

    <header class="text-center text-white">
        <h1><i class="fas fa-water"></i> SmartFlood Kabupaten Bandung</h1>
        <p>Sistem Monitoring dan Peringatan Dini Banjir Berbasis IoT</p>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="text-center text-white">
        <p class="mb-0">© 2025 Smart City Bandung</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @yield('scripts')
</body>
</html>