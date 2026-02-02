@extends('tampilan.tampilan')

@section('title','Pesanan Saya')

@section('content')

@if(session('success'))
<div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
    {{ session('error') }}
</div>
@endif

@if($pesanan->count() > 0)

<div class="space-y-6">

    @foreach($pesanan as $p)
    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6">

        {{-- HEADER --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

            <div>
                <h3 class="text-lg font-semibold text-gray-800">
                    Pesanan #{{ $p->id }}
                </h3>

                <div class="flex items-center gap-2 mt-2 text-sm">

                    <span class="text-gray-500">Status:</span>

                    @if($p->status === 'pending')
                    <span class="inline-flex items-center gap-1
                                 px-3 py-1 rounded-full text-xs font-medium
                                 bg-amber-100 text-amber-700">
                        ⏳ Pending
                    </span>

                    @elseif($p->status === 'dibatalkan')
                    <span class="inline-flex items-center gap-1
                                 px-3 py-1 rounded-full text-xs font-medium
                                 bg-red-100 text-red-700">
                        ❌ Dibatalkan
                    </span>

                    @else
                    <span class="inline-flex items-center gap-1
                                 px-3 py-1 rounded-full text-xs font-medium
                                 bg-emerald-100 text-emerald-700">
                        ✔ Selesai
                    </span>
                    @endif

                </div>
            </div>

            {{-- TOTAL --}}
            <div class="text-right">
                <p class="text-sm text-gray-500">
                    Total Pembayaran
                </p>
                <p class="text-2xl font-bold text-indigo-600 mt-1">
                    Rp {{ number_format($p->total,0,',','.') }}
                </p>
            </div>

        </div>

        {{-- AKSI --}}
        @if($p->status === 'pending')
        <div class="mt-6 pt-4 border-t border-gray-200 flex justify-end">
            <form method="POST" action="/pesanan/batal/{{ $p->id }}"
                  onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
                @csrf
                <button
                    class="text-sm font-medium text-red-600 hover:text-red-700 transition">
                    Batalkan Pesanan
                </button>
            </form>
        </div>
        @endif

    </div>
    @endforeach

</div>

@else

{{-- EMPTY STATE --}}
<div class="bg-white border border-gray-200 rounded-2xl p-14 text-center shadow-sm">

    <svg class="mx-auto w-14 h-14 text-gray-300 mb-4"
         fill="none" stroke="currentColor"
         stroke-width="1.5" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round"
              d="M9 12h6m-6 4h6M7.5 21h9a2.25 2.25 0 002.25-2.25V5.25A2.25 2.25 0 0016.5 3h-9A2.25 2.25 0 005.25 5.25v13.5A2.25 2.25 0 007.5 21z" />
    </svg>

    <h3 class="font-semibold text-gray-700 mb-1">
        Belum ada pesanan
    </h3>

    <p class="text-sm text-gray-500">
        Pesanan yang kamu buat akan muncul di sini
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
