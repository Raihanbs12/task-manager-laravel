<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - TaskManager</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-[#ff4d6d] to-[#1a1a1a] font-[Poppins]">

    <div class="w-full max-w-md">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <!-- Header -->
            <div class="text-center py-4 bg-gradient-to-r from-[#ff4d6d] to-[#ff758f] text-white font-bold text-xl">
                <i class="bi bi-person-plus-fill"></i> Register Akun
            </div>

            <!-- Body -->
            <div class="p-6">
                {{-- Alert sukses --}}
                @if(session('success'))
                    <div class="mb-4 p-3 rounded-lg bg-green-100 text-green-700 shadow">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Error validation --}}
                @if($errors->any())
                    <div class="mb-4 p-3 rounded-lg bg-red-100 text-red-700 shadow">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700">👤 Nama Lengkap</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus
                               class="w-full mt-1 px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-pink-400 focus:outline-none">
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700">📧 Alamat Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required
                               class="w-full mt-1 px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-pink-400 focus:outline-none">
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700">🔑 Password</label>
                        <input type="password" name="password" id="password" required
                               class="w-full mt-1 px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-pink-400 focus:outline-none">
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-gray-700">🔒 Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" required
                               class="w-full mt-1 px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-pink-400 focus:outline-none">
                    </div>

                    <button type="submit"
                            class="w-full py-3 rounded-xl font-bold text-white shadow-md bg-gradient-to-r from-[#ff4d6d] to-[#ff758f] hover:from-[#ff758f] hover:to-[#ff4d6d] transform hover:-translate-y-1 transition">
                        Submit
                    </button>