<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Area</title>
    <script src="https://cdn.tailwindcss.com"></script>
    {{-- Tambah ikon pakai Heroicons / Lucide --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/lucide-static/font/lucide.css">
</head>
<body class="bg-gray-100 font-sans antialiased">

    {{-- Navbar --}}
    @include('layouts2.user.navbar')

    {{-- Header --}}
    @include('layouts2.user.header')

    {{-- Main Content --}}
    <main class="container mx-auto my-8 px-4">
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('layouts2.user.footer')

</body>
</html>
