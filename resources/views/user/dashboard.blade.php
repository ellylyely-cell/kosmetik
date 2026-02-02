@extends('tampilan.tampilan')

@section('title','User Dashboard')

@section('content')

{{-- HEADER --}}
<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-800">
        Halo, {{ auth()->user()->name }} 👋
    </h1>
    <p class="text-sm text-gray-500 mt-1">
        Selamat datang kembali di dashboard akun kamu
    </p>
</div>

<div class="grid grid-cols-1 xl:grid-cols-4 gap-8">

    {{-- KONTEN UTAMA --}}
    <div class="xl:col-span-3 space-y-6">

        {{-- CARD AKUN --}}
        <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
            <h3 class="font-semibold text-gray-800 mb-5">
                Informasi Akun
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">

                <div>
                    <p class="text-gray-500">Nama</p>
                    <p class="font-medium text-gray-800 mt-1">
                        {{ auth()->user()->name }}
                    </p>
                </div>

                <div>
                    <p class="text-gray-500">NIM</p>
                    <p class="font-medium text-gray-800 mt-1">
                        {{ auth()->user()->nim }}
                    </p>
                </div>

                <div>
                    <p class="text-gray-500 mb-1">Status Akun</p>
                    @if(auth()->user()->status)
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full
                                 bg-emerald-100 text-emerald-700 text-xs font-semibold">
                        Aktif
                    </span>
                    @else
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full
                                 bg-red-100 text-red-700 text-xs font-semibold">
                        Tidak Aktif
                    </span>
                    @endif
                </div>

            </div>
        </div>

        {{-- NOTIF AKUN NONAKTIF --}}
        @if(!auth()->user()->status && auth()->user()->alasan_nonaktif)
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="font-semibold mb-1">
                Akun kamu sedang dinonaktifkan
            </p>
            <p>
                <span class="font-medium">Alasan:</span>
                {{ auth()->user()->alasan_nonaktif }}
            </p>
        </div>
        @endif

        {{-- PRODUK TERBARU --}}
        <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
            <h3 class="font-semibold text-gray-800 mb-5">
                Produk Terbaru
            </h3>

            @if(isset($produkTerbaru) && $produkTerbaru->count())
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                @foreach($produkTerbaru as $produk)
                <a href="/produk"
                   class="group border border-gray-200 rounded-xl overflow-hidden
                          hover:shadow-md transition bg-white">

                    <img
                        src="{{ $produk->image
                            ? asset('storage/produk/'.$produk->image)
                            : asset('images/no-image.png') }}"
                        class="w-full h-36 object-cover">

                    <div class="p-4 text-sm">
                        <p class="font-semibold text-gray-800 group-hover:text-indigo-600">
                            {{ $produk->name }}
                        </p>

                        <p class="text-indigo-600 font-medium mt-1">
                            Rp {{ number_format($produk->price,0,',','.') }}
                        </p>

                        <p class="text-gray-500 text-xs mt-2 line-clamp-2">
                            {{ $produk->description }}
                        </p>
                    </div>
                </a>
                @endforeach
            </div>
            @else
            <p class="text-sm text-gray-500">
                Belum ada produk terbaru
            </p>
            @endif
        </div>

        {{-- PRODUK TERLARIS --}}
        <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
            <h3 class="font-semibold text-gray-800 mb-5">
                Produk Terlaris
            </h3>

            @if(isset($produkTerlaris) && $produkTerlaris->count())
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                @foreach($produkTerlaris as $produk)
                <a href="/produk"
                   class="group border border-amber-200 bg-amber-50
                          rounded-xl overflow-hidden hover:shadow-md transition">

                    <img
                        src="{{ $produk->image
                            ? asset('storage/produk/'.$produk->image)
                            : asset('images/no-image.png') }}"
                        class="w-full h-36 object-cover">

                    <div class="p-4 text-sm">
                        <p class="font-semibold text-gray-800">
                            {{ $produk->name }}
                        </p>

                        <p class="text-indigo-600 font-medium mt-1">
                            Rp {{ number_format($produk->price,0,',','.') }}
                        </p>

                        <p class="text-gray-500 text-xs mt-2 line-clamp-2">
                            {{ $produk->description }}
                        </p>

                        <span class="inline-block mt-3 text-xs font-semibold text-amber-700">
                            ⭐ Produk Favorit
                        </span>
                    </div>
                </a>
                @endforeach
            </div>
            @else
            <p class="text-sm text-gray-500">
                Belum ada produk terlaris
            </p>
            @endif
        </div>

    </div>

    {{-- SIDEBAR --}}
    <div class="space-y-6">

        <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
            <h3 class="font-semibold text-gray-800 mb-3">
                Status Akun
            </h3>
            <p class="text-sm text-gray-500">
                @if(auth()->user()->status)
                Akun kamu aktif dan dapat menggunakan semua fitur.
                @else
                Akun kamu belum aktif, silakan hubungi admin.
                @endif
            </p>
        </div>

        <div class="bg-indigo-50 border border-indigo-100 rounded-2xl p-6">
            <p class="text-sm text-gray-700 mb-4">
                Ada kendala atau pertanyaan?
            </p>
            <a href="/ripot"
               class="inline-flex items-center justify-center gap-2
                      w-full bg-indigo-600 hover:bg-indigo-700
                      text-white text-sm font-medium
                      px-4 py-2 rounded-lg transition">
                Hubungi Admin
            </a>
        </div>

    </div>

</div>

@endsection
