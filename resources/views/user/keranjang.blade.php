@extends('tampilan.tampilan')

@section('title','Keranjang Belanja')

@section('content')

@if(session('cart') && count(session('cart')) > 0)

@php $total = 0; @endphp

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

    {{-- DAFTAR PRODUK --}}
    <div class="lg:col-span-2 space-y-5">

        @foreach(session('cart') as $id => $item)
        @php $total += $item['price'] * $item['qty']; @endphp

        <div class="bg-white border border-gray-200 rounded-2xl p-5
                    flex gap-5 items-center shadow-sm">

            {{-- IMAGE --}}
            <div class="w-24 h-24 rounded-xl bg-gray-100 overflow-hidden flex-shrink-0">
                @if(!empty($item['image']))
                <img src="{{ asset('storage/produk/'.$item['image']) }}"
                     class="w-full h-full object-cover"
                     alt="{{ $item['name'] }}">
                @else
                <div class="w-full h-full flex items-center justify-center text-xs text-gray-400">
                    No Image
                </div>
                @endif
            </div>

            {{-- INFO --}}
            <div class="flex-1">
                <h3 class="font-semibold text-gray-800">
                    {{ $item['name'] }}
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Jumlah: <span class="font-medium">{{ $item['qty'] }}</span>
                </p>

                <p class="text-indigo-600 font-semibold mt-2">
                    Rp {{ number_format($item['price'] * $item['qty'],0,',','.') }}
                </p>
            </div>

            {{-- REMOVE --}}
            <form method="POST" action="/cart/remove/{{ $id }}">
                @csrf
                <button
                    class="text-red-600 hover:text-red-700 text-sm font-medium transition">
                    Hapus
                </button>
            </form>

        </div>
        @endforeach

    </div>

    {{-- RINGKASAN --}}
    <div class="space-y-6">

        <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
            <h3 class="font-semibold text-gray-800 mb-4">
                Ringkasan Belanja
            </h3>

            <div class="flex justify-between text-sm text-gray-600 mb-3">
                <span>Total Item</span>
                <span>{{ count(session('cart')) }}</span>
            </div>

            <div class="flex justify-between text-base font-semibold text-gray-800 border-t pt-4">
                <span>Total Pembayaran</span>
                <span class="text-indigo-600">
                    Rp {{ number_format($total,0,',','.') }}
                </span>
            </div>
        </div>

        <form method="POST" action="/checkout">
            @csrf
            <button
                class="w-full flex items-center justify-center gap-2
                       bg-indigo-600 hover:bg-indigo-700
                       text-white px-6 py-3 rounded-xl
                       text-sm font-medium transition">
                Checkout Sekarang
            </button>
        </form>

        <a href="/produk"
           class="block text-center text-sm text-gray-500 hover:underline">
            ← Lanjutkan Belanja
        </a>

    </div>

</div>

@else

{{-- KERANJANG KOSONG --}}
<div class="bg-white border border-gray-200 rounded-2xl p-12 text-center shadow-sm">

    <svg class="mx-auto w-14 h-14 text-gray-300 mb-4"
         fill="none" stroke="currentColor"
         stroke-width="1.5" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round"
              d="M3 3h18l-1.5 9h-15L3 3z" />
    </svg>

    <h3 class="font-semibold text-gray-700 mb-1">
        Keranjang masih kosong
    </h3>

    <p class="text-sm text-gray-500">
        Yuk, mulai belanja produk favorit kamu
    </p>

    <a href="/produk"
       class="inline-flex items-center gap-2 mt-6
              bg-indigo-600 hover:bg-indigo-700
              text-white px-5 py-2 rounded-lg
              text-sm font-medium transition">
        Mulai Belanja
    </a>

</div>

@endif

@endsection
