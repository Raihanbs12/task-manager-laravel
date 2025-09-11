@extends('layouts2.user.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">Edit Profil</h2>

    @if(session('success'))
        <div class="mb-4 p-3 rounded-lg bg-green-100 text-green-700 shadow">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-md p-6">
        <form method="POST" action="{{ route('user.profile.update') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700">Nama</label>
                <input type="text" name="name" value="{{ $user->name }}" required
                       class="w-full rounded-lg border-gray-300 text-gray-700 shadow-sm focus:ring-2 focus:ring-indigo-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Email (tidak bisa diubah)</label>
                <input type="email" value="{{ $user->email }}" disabled
                       class="w-full rounded-lg border-gray-300 bg-gray-100 text-gray-600 shadow-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Password Baru (opsional)</label>
                <input type="password" name="password"
                       class="w-full rounded-lg border-gray-300 text-gray-700 shadow-sm focus:ring-2 focus:ring-indigo-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Konfirmasi Password</label>
                <input type="password" name="password_confirmation"
                       class="w-full rounded-lg border-gray-300 text-gray-700 shadow-sm focus:ring-2 focus:ring-indigo-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Foto Profil</label>
                @if($user->profile_photo)
                    <img src="{{ asset('storage/profile_photos/'.$user->profile_photo) }}" 
                         class="rounded-full w-24 h-24 object-cover mb-3 border-2 border-gray-300 shadow">
                @endif
                <input type="file" name="profile_photo"
                       class="w-full rounded-lg border-gray-300 text-gray-700 shadow-sm focus:ring-2 focus:ring-indigo-500">
            </div>

            <button type="submit" class="px-5 py-2 rounded-lg bg-green-600 text-white font-semibold shadow hover:bg-green-700 transition">
                Simpan Perubahan
            </button>
        </form>
    </div>
</div>
@endsection
