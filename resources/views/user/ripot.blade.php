@extends('tampilan.tampilan')

@section('title','Keluhan / Ripot')

@section('content')

<div class="max-w-4xl mx-auto space-y-8">

    {{-- ALERT --}}
    @if(session('success'))
    <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
        {{ session('error') }}
    </div>
    @endif

    {{-- HEADER --}}
    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6">
        <h1 class="text-xl font-bold text-gray-800">
            Pusat Keluhan & Bantuan
        </h1>
        <p class="text-sm text-gray-500 mt-1">
            Sampaikan kendala atau keluhan, admin akan segera menanggapi
        </p>
    </div>

    {{-- FORM KELUHAN --}}
    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">
            Buat Keluhan Baru
        </h2>

        <form method="POST" action="/ripot" class="space-y-4">
            @csrf

            <div>
                <textarea
                    name="pesan"
                    rows="4"
                    required
                    placeholder="Tuliskan keluhan, kendala, atau pertanyaan kamu secara jelas..."
                    class="w-full rounded-xl border border-gray-300
                           px-4 py-3 text-sm
                           focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600"></textarea>

                @error('pesan')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end">
                <button
                    class="inline-flex items-center gap-2
                           px-6 py-2.5 rounded-xl
                           text-sm font-semibold
                           bg-indigo-600 text-white
                           hover:bg-indigo-700 transition">
                    Kirim Keluhan
                </button>
            </div>
        </form>
    </div>

    {{-- RIWAYAT --}}
    <div class="space-y-4">
        <h2 class="text-lg font-semibold text-gray-800">
            Riwayat Keluhan Saya
        </h2>

        @forelse($ripots as $r)
        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6 space-y-4">

            <div class="flex items-start justify-between gap-4">
                <p class="text-sm text-gray-700 leading-relaxed">
                    {{ $r->pesan }}
                </p>

                {{-- STATUS --}}
                @if($r->status === 'pending')
                <span class="inline-flex items-center px-3 py-1
                             rounded-full text-xs font-medium
                             bg-amber-100 text-amber-700">
                    Menunggu
                </span>
                @else
                <span class="inline-flex items-center px-3 py-1
                             rounded-full text-xs font-medium
                             bg-emerald-100 text-emerald-700">
                    Dibalas
                </span>
                @endif
            </div>

            {{-- BALASAN ADMIN --}}
            @if($r->balasan)
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4">
                <p class="text-xs font-semibold text-emerald-700 uppercase">
                    Balasan Admin
                </p>
                <p class="text-sm text-gray-700 mt-1">
                    {{ $r->balasan }}
                </p>
            </div>
            @endif

            {{-- AKSI --}}
            <form
                method="POST"
                action="/ripot/{{ $r->id }}"
                onsubmit="return confirm('Yakin ingin menghapus keluhan ini?')"
                class="text-right">
                @csrf
                @method('DELETE')

                <button
                    class="inline-flex items-center gap-1
                           text-sm text-red-600 hover:text-red-700 transition">
                    Hapus Keluhan
                </button>
            </form>

        </div>
        @empty
        <div class="bg-white border border-gray-200 rounded-2xl p-10 text-center text-sm text-gray-500">
            Belum ada keluhan yang dikirim
        </div>
        @endforelse
    </div>

</div>

@endsection
