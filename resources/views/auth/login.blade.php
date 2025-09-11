<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TaskManager</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-[#ff4d6d] to-[#1a1a1a] font-[Poppins]">

    <div class="w-full max-w-md">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <!-- Header -->
            <div class="text-center py-4 bg-gradient-to-r from-[#ff4d6d] to-[#ff758f] text-white font-bold text-xl">
                <i class="bi bi-shield-lock-fill"></i> Login
            </div>

            <!-- Body -->
            <div class="p-6">
                {{-- Error Message --}}
                @if($errors->any())
                    <div class="mb-4 p-3 rounded-lg bg-red-100 text-red-700 shadow">
                        {{ $errors->first() }}
                    </div>
                @endif

                {{-- Form Login --}}
                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700">📧 Email</label>
                        <input type="email" name="email" id="email" required autofocus
                               placeholder="Masukkan email kamu"
                               class="w-full mt-1 px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-pink-400 focus:outline-none">
                    </div>
                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700">🔑 Password</label>
                        <input type="password" name="password" id="password" required
                               placeholder="Masukkan password"
                               class="w-full mt-1 px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-pink-400 focus:outline-none">
                    </div>
                    <button type="submit"
                            class="w-full py-3 rounded-xl font-bold text-white shadow-md bg-gradient-to-r from-[#ff4d6d] to-[#ff758f] hover:from-[#ff758f] hover:to-[#ff4d6d] transform hover:-translate-y-1 transition">
                        Login 🔥
                    </button>
                </form>
            </div>
        </div>

        <!-- Register link -->
        <div class="text-center mt-4">
            <p class="text-white">
                Belum punya akun? 
                <a href="{{ route('register') }}" class="font-bold text-[#ff4d6d] hover:underline">
                    Register dulu bro 😎
                </a>
            </p>
        </div>
    </div>

    <!-- Bootstrap Icons tetap dipakai -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</body>
</html>
