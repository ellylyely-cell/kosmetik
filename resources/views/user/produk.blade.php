@extends('tampilan.tampilan')
@section('title','PRODUK KOSMETIK')

@section('content')

{{-- ALERT --}}
@if(session('success'))
<div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
    {{ session('success') }}
</div>
@endif

{{-- HEADER --}}
<div class="mb-8">
    <h2 class="text-2xl font-bold text-gray-800">
        Produk kosmetik
    </h2>
    <p class="text-sm text-gray-500 mt-1">
        Pilih ikan predator terbaik dengan kualitas unggulan
    </p>
</div>

{{-- PRODUK LIST --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">

    @foreach($products as $p)
    <div class="group bg-white border border-gray-200 rounded-2xl
                overflow-hidden shadow-sm hover:shadow-lg transition
                flex flex-col">

        {{-- IMAGE --}}
        <div class="relative h-56 bg-gray-100 overflow-hidden">

            @if($p->image)
            <img src="{{ asset('storage/produk/'.$p->image) }}"
                 alt="{{ $p->name }}"
                 class="w-full h-full object-cover
                        transition duration-300 group-hover:scale-105">
            @else
            <div class="h-full flex items-center justify-center text-sm text-gray-400">
                No Image
            </div>
            @endif

            {{-- BADGE STOK --}}
            @if($p->stock <= 0)
            <span class="absolute top-3 right-3
                         inline-flex items-center gap-1
                         bg-red-600 text-white text-xs
                         px-3 py-1 rounded-full shadow">
                ❌ Habis
            </span>
            @elseif($p->stock <= 5)
            <span class="absolute top-3 right-3
                         inline-flex items-center gap-1
                         bg-amber-500 text-white text-xs
                         px-3 py-1 rounded-full shadow">
                ⚠ Sisa {{ $p->stock }}
            </span>
            @endif

        </div>

        {{-- CONTENT --}}
        <div class="p-5 flex flex-col flex-1">

            <h3 class="font-semibold text-gray-800 text-lg leading-snug
                       group-hover:text-indigo-600 transition">
                {{ $p->name }}
            </h3>

            <p class="text-sm text-gray-500 mt-2 line-clamp-2">
                {{ $p->description }}
            </p>

            <div class="mt-4 flex items-center justify-between">
                <span class="text-xl font-bold text-indigo-600">
                    Rp {{ number_format($p->price,0,',','.') }}
                </span>

                <span class="inline-flex items-center gap-1 text-xs text-gray-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                         stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M20 13V7a2 2 0 00-2-2H6a2 2 0 00-2 2v6" />
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M4 13l2 7h12l2-7" />
                    </svg>
                    Stok {{ $p->stock }}
                </span>
            </div>

            {{-- ACTION --}}
            <form method="POST" action="/cart/add/{{ $p->id }}" class="mt-auto pt-5">
                @csrf

                @if($p->stock > 0)
                <button
                    class="w-full inline-flex items-center justify-center gap-2
                           bg-indigo-600 hover:bg-indigo-700
                           text-white py-2.5 rounded-lg
                           text-sm font-semibold transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                         stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M3 3h18l-1.5 9h-15L3 3z" />
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M7.5 21a.75.75 0 100-1.5.75.75 0 000 1.5zM16.5 21a.75.75 0 100-1.5.75.75 0 000 1.5z" />
                    </svg>
                    Tambah ke Keranjang
                </button>
                @else
                <button disabled
                        class="w-full bg-gray-300 text-gray-600 py-2.5
                               rounded-lg text-sm font-medium cursor-not-allowed">
                    Stok Habis
                </button>
                @endif
            </form>

        </div>
    </div>
    @endforeach

</div>

@endsection
