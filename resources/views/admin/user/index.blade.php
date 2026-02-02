@extends('tampilan.tampilanadmin')

@section('title','Kelola User')

@section('content')

{{-- Header --}}
<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Kelola User</h1>
        <p class="text-sm text-gray-500 mt-1">
            Aktivasi dan nonaktifkan user sistem
        </p>
    </div>
</div>

{{-- Alert --}}
@if(session('success'))
<div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
    {{ session('success') }}
</div>
@endif

{{-- List User --}}
<div class="space-y-4">

@foreach($users as $user)
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200">

        {{-- Header User --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between p-5 gap-4">

            <div>
                <p class="font-semibold text-gray-800">{{ $user->name }}</p>
                <p class="text-sm text-gray-500">NIM: {{ $user->nim }}</p>
            </div>

            <div class="flex items-center gap-3">
                @if($user->status)
                    <span class="px-4 py-1.5 text-sm rounded-full bg-emerald-100 text-emerald-700 font-medium">
                        Aktif
                    </span>
                @else
                    <span class="px-4 py-1.5 text-sm rounded-full bg-red-100 text-red-700 font-medium">
                        Nonaktif
                    </span>
                @endif
            </div>
        </div>

        {{-- Detail --}}
        <div class="border-t px-5 py-4 bg-gray-50">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">

                {{-- Alasan --}}
                <div class="md:col-span-2">
                    <p class="text-xs text-gray-500 mb-1">Alasan Nonaktif</p>
                    <p class="text-sm text-gray-700">
                        {{ $user->alasan_nonaktif ?? 'Tidak ada' }}
                    </p>
                </div>

                {{-- Aksi --}}
                <div>
                    @if($user->status)
                        <form method="POST"
                              action="/admin/users/{{ $user->id }}/toggle-status"
                              class="space-y-2">
                            @csrf
                            <textarea name="alasan_nonaktif" rows="2" required
                                      placeholder="Alasan menonaktifkan user"
                                      class="w-full rounded-xl border-gray-300 text-sm
                                             focus:ring-2 focus:ring-red-500 focus:border-red-500"></textarea>
                            <button class="w-full py-2 rounded-xl text-sm font-semibold
                                           bg-red-600 text-white hover:bg-red-700">
                                Nonaktifkan
                            </button>
                        </form>
                    @else
                        <form method="POST"
                              action="/admin/users/{{ $user->id }}/toggle-status">
                            @csrf
                            <button class="w-full py-2 rounded-xl text-sm font-semibold
                                           bg-emerald-600 text-white hover:bg-emerald-700">
                                Aktifkan
                            </button>
                        </form>
                    @endif
                </div>

            </div>
        </div>

    </div>
@endforeach

</div>

@endsection
