@extends('layouts.app')

@section('title', 'Dashboard User')

@section('content')
<div class="container mx-auto p-6">
    <div class="bg-white rounded-xl shadow p-6">
        <h1 class="text-2xl font-bold mb-4">Dashboard User</h1>
        <p class="mb-4">Halo <span class="font-semibold">{{ Auth::user()->name }}</span> 👋</p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-indigo-100 p-4 rounded-lg shadow">
                <h2 class="font-semibold">Profil Saya</h2>
                <a href="#" class="text-blue-600 hover:underline">Lihat detail</a>
            </div>
            <div class="bg-pink-100 p-4 rounded-lg shadow">
                <h2 class="font-semibold">Riwayat Transaksi</h2>
                <a href="#" class="text-blue-600 hover:underline">Lihat riwayat</a>
            </div>
        </div>
    </div>
</div>
@endsection
