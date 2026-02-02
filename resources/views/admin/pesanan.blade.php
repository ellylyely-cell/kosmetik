@extends('tampilan.tampilan')

@section('title','Manajemen Pesanan')

@section('content')

{{-- Alert --}}
@if(session('success'))
<div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
    {{ session('success') }}
</div>
@endif

{{-- Kosong --}}
@if($pesanan->count() === 0)
<div class="bg-white rounded-2xl shadow-sm p-10 text-center text-gray-400">
    Belum ada pesanan masuk
</div>

@else
{{-- List Pesanan --}}
<div class="space-y-4">

@foreach($pesanan as $p)
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200">

        {{-- Header --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between
                    px-6 py-4 gap-3 border-b">

            <div>
                <p class="font-semibold text-gray-800">
                    {{ $p->user->name ?? 'User tidak diketahui' }}
                </p>
                <p class="text-xs text-gray-500">
                    {{ $p->created_at->format('d M Y') }}
                </p>
            </div>

            <div class="flex items-center gap-3">
                <span class="px-4 py-1.5 text-sm rounded-full font-medium
                    @if($p->status === 'pending') bg-amber-100 text-amber-700
                    @elseif($p->status === 'diproses') bg-blue-100 text-blue-700
                    @elseif($p->status === 'selesai') bg-emerald-100 text-emerald-700
                    @else bg-red-100 text-red-700
                    @endif">
                    {{ ucfirst($p->status) }}
                </span>

                <span class="font-bold text-indigo-600">
                    Rp {{ number_format($p->total,0,',','.') }}
                </span>
            </div>
        </div>

        {{-- Aksi --}}
        <div class="px-6 py-4 bg-gray-50">

            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                {{-- Update Status --}}
                <form method="POST"
                      action="/admin/pesanan/{{ $p->id }}/status"
                      class="flex items-center gap-2">
                    @csrf
                    <select name="status"
                            class="rounded-xl border-gray-300 text-sm
                                   focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="pending" @selected($p->status==='pending')>Pending</option>
                        <option value="diproses" @selected($p->status==='diproses')>Diproses</option>
                        <option value="selesai" @selected($p->status==='selesai')>Selesai</option>
                        <option value="dibatalkan" @selected($p->status==='dibatalkan')>Dibatalkan</option>
                    </select>

                    <button class="px-4 py-2 rounded-xl text-sm font-semibold
                                   bg-indigo-600 text-white hover:bg-indigo-700">
                        Update
                    </button>
                </form>

                {{-- Hapus --}}
                @if(in_array($p->status, ['selesai','dibatalkan']))
                <form method="POST"
                      action="/admin/pesanan/{{ $p->id }}"
                      onsubmit="return confirm('Hapus pesanan ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="px-4 py-2 rounded-xl text-sm font-semibold
                                   bg-red-50 text-red-600 hover:bg-red-100">
                        Hapus Pesanan
                    </button>
                </form>
                @endif

            </div>
        </div>

    </div>
@endforeach

</div>
@endif

@endsection
