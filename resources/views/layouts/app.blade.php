<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f5f7fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar {
            background: linear-gradient(90deg, #0d6efd, #0b5ed7);
        }
        .navbar-brand {
            font-weight: bold;
            letter-spacing: 1px;
            color: white !important;
        }
        .hero {
            background: linear-gradient(to right, #0d6efd, #0b5ed7);
            color: white;
            padding: 60px 20px;
            text-align: center;
            border-radius: 0 0 20px 20px;
        }
        .hero h1 {
            font-size: 2.5rem;
            font-weight: 700;
        }
        footer {
            background: #0b5ed7;
            color: #f8f9fa;
            text-align: center;
            padding: 20px 0;
            margin-top: 40px;
            border-radius: 20px 20px 0 0;
        }
    </style>
</head>
<body>

    {{-- Navbar --}}
    @include('partials.navbar')

    {{-- Header --}}
    @include('partials.header')

    <main class="container py-4">
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>