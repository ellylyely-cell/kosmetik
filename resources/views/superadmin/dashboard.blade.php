@extends('tampilan.tampilansuperadmin')

@section('title','Dashboard Super Admin')

@section('content')

{{-- HEADER --}}
<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-800">
        Dashboard Super Admin
    </h1>
    <p class="text-sm text-gray-500 mt-1">
        Ringkasan data sistem secara keseluruhan
    </p>
</div>

{{-- STAT CARDS --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    {{-- TOTAL USER --}}
    <div class="relative bg-white rounded-2xl border border-gray-200 shadow-sm p-6 overflow-hidden">
        <div class="absolute right-0 top-0 h-full w-1 bg-indigo-500"></div>

        <div class="flex items-start justify-between">
            <div>
                <p class="text-sm text-gray-500">Total User</p>
                <p class="mt-2 text-4xl font-extrabold text-gray-800">
                    {{ $totalUser }}
                </p>
            </div>

            <div class="p-3 rounded-xl bg-indigo-100 text-indigo-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M4.5 20.118a7.5 7.5 0 0115 0" />
                </svg>
            </div>
        </div>
    </div>

    {{-- TOTAL ADMIN --}}
    <div class="relative bg-white rounded-2xl border border-gray-200 shadow-sm p-6 overflow-hidden">
        <div class="absolute right-0 top-0 h-full w-1 bg-emerald-500"></div>

        <div class="flex items-start justify-between">
            <div>
                <p class="text-sm text-gray-500">Total Admin</p>
                <p class="mt-2 text-4xl font-extrabold text-gray-800">
                    {{ $totalAdmin }}
                </p>
            </div>

            <div class="p-3 rounded-xl bg-emerald-100 text-emerald-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M16.5 18.75h-9A2.25 2.25 0 015.25 16.5v-9A2.25 2.25 0 017.5 5.25h9A2.25 2.25 0 0118.75 7.5v9A2.25 2.25 0 0116.5 18.75z" />
                </svg>
            </div>
        </div>
    </div>

    {{-- TOTAL PESANAN --}}
    <div class="relative bg-white rounded-2xl border border-gray-200 shadow-sm p-6 overflow-hidden">
        <div class="absolute right-0 top-0 h-full w-1 bg-amber-500"></div>

        <div class="flex items-start justify-between">
            <div>
                <p class="text-sm text-gray-500">Total Pesanan</p>
                <p class="mt-2 text-4xl font-extrabold text-gray-800">
                    {{ $totalPesanan }}
                </p>
            </div>

            <div class="p-3 rounded-xl bg-amber-100 text-amber-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 12h6m-6 4h6M7.5 21h9a2.25 2.25 0 002.25-2.25V5.25A2.25 2.25 0 0016.5 3h-9A2.25 2.25 0 005.25 5.25v13.5A2.25 2.25 0 007.5 21z" />
                </svg>
            </div>
        </div>
    </div>

</div>

{{-- INFO PANEL --}}
<div class="mt-10 bg-gradient-to-r from-indigo-50 to-white
            border border-indigo-100 rounded-2xl p-6">
    <p class="font-semibold text-gray-800">
        Selamat datang, Super Admin 👑
    </p>
    <p class="text-sm text-gray-600 mt-1">
        Anda memiliki kontrol penuh terhadap user, admin, dan seluruh data sistem.
    </p>
</div>

@endsection
