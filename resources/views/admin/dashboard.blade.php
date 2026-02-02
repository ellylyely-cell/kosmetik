@extends('tampilan.tampilanadmin')

@section('title','Dashboard Admin')

@section('content')

{{-- Header Dashboard --}}
<div class="mb-8 rounded-3xl bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-500
            p-8 text-white shadow-xl">
    <h1 class="text-3xl font-bold">Dashboard Admin</h1>
    <p class="text-sm opacity-90 mt-1">
        Pantau aktivitas sistem secara ringkas dan cepat
    </p>
</div>

{{-- Statistik Utama --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">

    {{-- Produk --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br
                from-indigo-500 to-indigo-700 p-6 text-white shadow-lg">
        <p class="text-sm opacity-90">Total Produk</p>
        <p class="text-4xl font-extrabold mt-2">{{ $totalProduk }}</p>
        <div class="absolute right-4 bottom-4 opacity-20">
            <svg class="w-20 h-20" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M20.25 7.5l-8.25-4.5-8.25 4.5m16.5 0v9l-8.25 4.5-8.25-4.5v-9" />
            </svg>
        </div>
    </div>

    {{-- Pesanan --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br
                from-emerald-500 to-emerald-700 p-6 text-white shadow-lg">
        <p class="text-sm opacity-90">Total Pesanan</p>
        <p class="text-4xl font-extrabold mt-2">{{ $totalPesanan }}</p>
        <div class="absolute right-4 bottom-4 opacity-20">
            <svg class="w-20 h-20" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M9 12h6m-6 4h6M7.5 21h9a2.25 2.25 0 002.25-2.25V5.25A2.25 2.25 0 0016.5 3h-9A2.25 2.25 0 005.25 5.25v13.5A2.25 2.25 0 007.5 21z" />
            </svg>
        </div>
    </div>

    {{-- Keluhan --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br
                from-amber-500 to-orange-600 p-6 text-white shadow-lg">
        <p class="text-sm opacity-90">Keluhan Masuk</p>
        <p class="text-4xl font-extrabold mt-2">{{ $totalKeluhan }}</p>
        <div class="absolute right-4 bottom-4 opacity-20">
            <svg class="w-20 h-20" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M7.5 8.25h9m-9 3.75h6m-3 9a9 9 0 100-18 9 9 0 000 18z" />
            </svg>
        </div>
    </div>

</div>

{{-- Info Panel --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    <div class="bg-white rounded-2xl shadow-md p-6">
        <h3 class="font-semibold text-gray-800 mb-2">
            Selamat Datang 👋
        </h3>
        <p class="text-sm text-gray-600">
            Gunakan dashboard ini untuk mengelola produk, memantau pesanan,
            serta menangani keluhan pengguna secara efisien.
        </p>
    </div>

    <div class="bg-gray-900 rounded-2xl shadow-md p-6 text-white">
        <h3 class="font-semibold mb-2">
            Tips Admin
        </h3>
        <p class="text-sm opacity-90">
            Periksa stok produk secara berkala dan respon keluhan secepat mungkin
            untuk meningkatkan kepuasan pengguna.
        </p>
    </div>

</div>

@endsection
