@extends('tampilan.tampilanadmin')

@section('title','Manajemen Produk')

@section('content')

{{-- Header --}}
<div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Manajemen Produk</h1>
        <p class="text-sm text-gray-500 mt-1">
            Kelola data produk yang tersedia
        </p>
    </div>

    <a href="/admin/produk/create"
       class="inline-flex items-center gap-2
              px-6 py-2.5 rounded-full
              bg-gradient-to-r from-indigo-600 to-purple-600
              text-white text-sm font-semibold
              hover:opacity-90 transition shadow-lg">
        + Tambah Produk
    </a>
</div>

{{-- Alert --}}
@if(session('success'))
<div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-200
            px-4 py-3 text-sm text-emerald-700">
    {{ session('success') }}
</div>
@endif

{{-- Kosong --}}
@if($products->count() === 0)
<div class="bg-white rounded-2xl shadow-sm p-10 text-center">
    <p class="text-gray-400">Belum ada produk yang ditambahkan</p>
</div>

@else
{{-- Grid Produk --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

    @foreach($products as $p)
    <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition overflow-hidden">

        {{-- Gambar --}}
        <div class="h-48 bg-gray-100 flex items-center justify-center">
            @if($p->image)
                <img src="{{ asset('storage/produk/'.$p->image) }}"
                     class="w-full h-full object-cover">
            @else
                <span class="text-gray-400 text-sm">Tidak ada gambar</span>
            @endif
        </div>

        {{-- Konten --}}
        <div class="p-5 space-y-3">
            <h3 class="font-semibold text-gray-800 truncate">
                {{ $p->name }}
            </h3>

            <p class="text-indigo-600 font-bold text-sm">
                Rp {{ number_format($p->price,0,',','.') }}
            </p>

            <div class="flex justify-between items-center">
                <span class="text-xs px-3 py-1 rounded-full font-medium
                    {{ $p->stock > 0
                        ? 'bg-emerald-100 text-emerald-700'
                        : 'bg-red-100 text-red-700' }}">
                    Stok: {{ $p->stock }}
                </span>

                <a href="/admin/produk/{{ $p->id }}/edit"
                   class="text-sm font-semibold text-indigo-600 hover:underline">
                    Edit →
                </a>
            </div>
        </div>
    </div>
    @endforeach

</div>
@endif

@endsection
