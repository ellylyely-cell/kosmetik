@extends('tampilan.tampilanadmin')

@section('title','Profil Admin')

@section('content')

{{-- Alert --}}
@if(session('success'))
<div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
    {{ session('success') }}
</div>
@endif

<div class="max-w-6xl mx-auto space-y-8">

    {{-- Header Profil --}}
    <div class="relative bg-gradient-to-r from-indigo-600 to-purple-600
                rounded-3xl p-8 text-white shadow-xl">

        <div class="flex flex-col md:flex-row md:items-center gap-6">

            {{-- Avatar --}}
            <label for="foto"
                   class="relative w-32 h-32 rounded-full overflow-hidden
                          border-4 border-white shadow-lg cursor-pointer">
                @if($user->foto)
                    <img src="{{ asset('storage/'.$user->foto) }}"
                         class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center
                                bg-white/20 text-sm">
                        Upload Foto
                    </div>
                @endif

                <span class="absolute inset-0 bg-black/30 opacity-0
                             hover:opacity-100 flex items-center justify-center
                             text-xs transition">
                    Ganti Foto
                </span>
            </label>

            {{-- Info --}}
            <div>
                <h1 class="text-2xl font-bold">{{ $user->name }}</h1>
                <p class="text-sm opacity-90">
                    {{ strtoupper($user->role) }}
                </p>
                <p class="text-xs opacity-75 mt-1">
                    NIM / ID: {{ $user->nim }}
                </p>
            </div>

        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Form Profil --}}
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-md p-6">

            <h2 class="font-semibold text-gray-800 mb-4">
                Informasi Pribadi
            </h2>

            <form action="{{ route('profil.update') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="space-y-5">
                @csrf

                <input id="foto" type="file" name="foto" class="hidden">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-xs text-gray-500">Nama</label>
                        <input type="text" name="name"
                               value="{{ old('name',$user->name) }}"
                               class="mt-1 w-full rounded-xl border-gray-300
                                      focus:ring-2 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="text-xs text-gray-500">NIM / ID</label>
                        <input type="text" name="nim"
                               value="{{ old('nim',$user->nim) }}"
                               class="mt-1 w-full rounded-xl border-gray-300
                                      focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>

                <div>
                    <label class="text-xs text-gray-500">No HP</label>
                    <input type="text" name="no_hp"
                           value="{{ old('no_hp',$user->no_hp) }}"
                           class="mt-1 w-full rounded-xl border-gray-300
                                  focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="text-xs text-gray-500">Alamat</label>
                    <textarea name="alamat" rows="3"
                              class="mt-1 w-full rounded-xl border-gray-300
                                     focus:ring-2 focus:ring-indigo-500">{{ old('alamat',$user->alamat) }}</textarea>
                </div>

                <div>
                    <label class="text-xs text-gray-500">Role</label>
                    <input type="text"
                           value="{{ strtoupper($user->role) }}"
                           disabled
                           class="mt-1 w-full rounded-xl bg-gray-100 border-gray-300">
                </div>

                <div class="pt-4 border-t">
                    <button class="px-6 py-2.5 rounded-full
                                   bg-indigo-600 text-white text-sm font-semibold
                                   hover:bg-indigo-700">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

        {{-- Keamanan --}}
        <div class="bg-white rounded-2xl shadow-md p-6">

            <h2 class="font-semibold text-gray-800 mb-4">
                Keamanan Akun
            </h2>

            <form action="{{ route('profil.password') }}"
                  method="POST"
                  class="space-y-4">
                @csrf

                <div>
                    <label class="text-xs text-gray-500">Password Lama</label>
                    <input type="password" name="password_lama"
                           class="mt-1 w-full rounded-xl border-gray-300
                                  focus:ring-2 focus:ring-red-500">
                </div>

                <div>
                    <label class="text-xs text-gray-500">Password Baru</label>
                    <input type="password" name="password_baru"
                           class="mt-1 w-full rounded-xl border-gray-300
                                  focus:ring-2 focus:ring-red-500">
                </div>

                <div>
                    <label class="text-xs text-gray-500">Konfirmasi Password</label>
                    <input type="password" name="password_baru_confirmation"
                           class="mt-1 w-full rounded-xl border-gray-300
                                  focus:ring-2 focus:ring-red-500">
                </div>

                <div class="pt-4 border-t">
                    <button class="w-full py-2.5 rounded-full
                                   bg-red-600 text-white text-sm font-semibold
                                   hover:bg-red-700">
                        Ganti Password
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

@endsection
