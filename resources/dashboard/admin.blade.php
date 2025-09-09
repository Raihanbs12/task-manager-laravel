@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container mx-auto p-6">
    <div class="bg-white rounded-xl shadow p-6">
        <h1 class="text-2xl font-bold mb-4">Dashboard Admin</h1>
        <p class="mb-4">Selamat datang <span class="font-semibold">{{ Auth::user()->name }}</span> 👋</p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-blue-100 p-4 rounded-lg shadow">
                <h2 class="font-semibold">Total User</h2>
                <p class="text-xl">120</p>
            </div>
            <div class="bg-green-100 p-4 rounded-lg shadow">
                <h2 class="font-semibold">Total Produk</h2>
                <p class="text-xl">56</p>
            </div>
            <div class="bg-yellow-100 p-4 rounded-lg shadow">
                <h2 class="font-semibold">Transaksi</h2>
                <p class="text-xl">230</p>
            </div>
        </div>
    </div>
</div>
@endsection
