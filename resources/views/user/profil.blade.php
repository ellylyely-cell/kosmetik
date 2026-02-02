@extends('tampilan.tampilan')

@section('title','Profil User')

@section('content')

<div class="max-w-4xl mx-auto space-y-8">

    {{-- ALERT --}}
    @if(session('success'))
    <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
        {{ session('success') }}
    </div>
    @endif

    {{-- HEADER PROFIL --}}
    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6 flex items-center gap-6">
        @if($user->foto)
        <img src="{{ asset('storage/'.$user->foto) }}"
             class="w-24 h-24 rounded-full object-cover border border-gray-200">
        @else
        <div class="w-24 h-24 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-semibold text-xl">
            {{ strtoupper(substr($user->name,0,1)) }}
        </div>
        @endif

        <div>
            <h2 class="text-xl font-bold text-gray-800">
                {{ $user->name }}
            </h2>
            <p class="text-sm text-gray-500">
                NIM: {{ $user->nim ?? '-' }}
            </p>
            <p class="text-sm text-gray-500">
                {{ $user->no_hp ?? 'No HP belum diisi' }}
            </p>
        </div>
    </div>

    {{-- EDIT PROFIL --}}
    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-6">
            Edit Profil
        </h3>

        <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            {{-- FOTO --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Foto Profil
                </label>

                <div class="flex items-center gap-5">
                    <label class="inline-flex items-center gap-2 px-4 py-2
                                   rounded-lg border border-gray-300
                                   text-sm text-gray-700 cursor-pointer
                                   hover:bg-gray-50 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor"
                             stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 16.5V7.5M7.5 12h9" />
                        </svg>
                        Upload Foto
                        <input type="file" name="foto" class="hidden">
                    </label>

                    <span class="text-xs text-gray-500">
                        JPG / PNG, maks 2MB
                    </span>
                </div>
            </div>

            {{-- NAMA --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Nama Lengkap
                </label>
                <input type="text" name="name"
                       value="{{ old('name',$user->name) }}"
                       class="w-full rounded-xl border border-gray-300
                              focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">
            </div>

            {{-- GRID --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        NIM
                    </label>
                    <input type="text" name="nim"
                           value="{{ old('nim',$user->nim) }}"
                           class="w-full rounded-xl border border-gray-300
                                  focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        No HP
                    </label>
                    <input type="text" name="no_hp"
                           value="{{ old('no_hp',$user->no_hp) }}"
                           class="w-full rounded-xl border border-gray-300
                                  focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">
                </div>
            </div>

            {{-- ALAMAT --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Alamat
                </label>
                <textarea name="alamat" rows="3"
                          class="w-full rounded-xl border border-gray-300
                                 focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">{{ old('alamat',$user->alamat) }}</textarea>
            </div>

            <div class="pt-4 border-t border-gray-200">
                <button
                    class="px-6 py-2.5 rounded-xl text-sm font-semibold
                           bg-indigo-600 text-white hover:bg-indigo-700 transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    {{-- KEAMANAN --}}
    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-5">
            Keamanan Akun
        </h3>

        <form action="{{ route('profil.password') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Password Lama
                </label>
                <input type="password" name="password_lama"
                       class="w-full rounded-xl border border-gray-300
                              focus:border-red-600 focus:ring-1 focus:ring-red-600">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Password Baru
                </label>
                <input type="password" name="password_baru"
                       class="w-full rounded-xl border border-gray-300
                              focus:border-red-600 focus:ring-1 focus:ring-red-600">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Konfirmasi Password Baru
                </label>
                <input type="password" name="password_baru_confirmation"
                       class="w-full rounded-xl border border-gray-300
                              focus:border-red-600 focus:ring-1 focus:ring-red-600">
            </div>

            <div class="pt-4 border-t border-gray-200">
                <button
                    class="px-6 py-2.5 rounded-xl text-sm font-semibold
                           bg-red-600 text-white hover:bg-red-700 transition">
                    Ganti Password
                </button>
            </div>
        </form>
    </div>

</div>

@endsection
