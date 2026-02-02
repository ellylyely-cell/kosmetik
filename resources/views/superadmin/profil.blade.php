@extends('tampilan.tampilansuperadmin')

@section('title', 'Profil Super Admin')

@section('content')

<div class="max-w-6xl mx-auto space-y-8">

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Profil Super Admin</h1>
        <p class="text-sm text-gray-500 mt-1">
            Kelola informasi akun dan keamanan
        </p>
    </div>

    @if(session('success'))
    <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
        {{ session('success') }}
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- CARD PROFIL --}}
        <div class="lg:col-span-2 bg-white border border-gray-200 rounded-2xl shadow-sm p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-6">
                Informasi Profil
            </h2>

            <form action="{{ route('profil.update') }}"
                method="POST"
                enctype="multipart/form-data"
                class="space-y-6">
                @csrf

                <div class="flex flex-col md:flex-row gap-6">

                    {{-- FOTO --}}
                    <div class="flex flex-col items-center gap-3">
                        <label for="foto"
                            class="w-32 h-32 rounded-full overflow-hidden
                                   border-2 border-dashed border-gray-300
                                   cursor-pointer hover:border-indigo-500 transition">
                            @if($user->foto)
                            <img src="{{ asset('storage/'.$user->foto) }}"
                                class="w-full h-full object-cover">
                            @else
                            <div class="w-full h-full flex items-center justify-center text-xs text-gray-400">
                                Upload Foto
                            </div>
                            @endif
                        </label>
                        <input id="foto" type="file" name="foto" class="hidden">
                        <p class="text-xs text-gray-500">Klik untuk mengganti</p>
                    </div>

                    {{-- FORM --}}
                    <div class="flex-1 grid grid-cols-1 md:grid-cols-2 gap-4">

                        <div>
                            <label class="text-sm font-medium text-gray-700">Nama</label>
                            <input type="text" name="name"
                                value="{{ old('name', $user->name) }}"
                                class="mt-1 w-full rounded-lg border border-gray-300
                                       focus:border-indigo-600 focus:ring-indigo-600">
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-700">ID Super Admin</label>
                            <input type="text" name="nim"
                                value="{{ old('nim', $user->nim) }}"
                                class="mt-1 w-full rounded-lg border border-gray-300
                                       focus:border-indigo-600 focus:ring-indigo-600">
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-700">No HP</label>
                            <input type="text" name="no_hp"
                                value="{{ old('no_hp', $user->no_hp) }}"
                                class="mt-1 w-full rounded-lg border border-gray-300
                                       focus:border-indigo-600 focus:ring-indigo-600">
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-700">Role</label>
                            <input type="text" value="SUPER ADMIN" disabled
                                class="mt-1 w-full rounded-lg border border-gray-300
                                       bg-gray-100 text-gray-600">
                        </div>

                    </div>
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-700">Alamat</label>
                    <textarea name="alamat" rows="3"
                        class="mt-1 w-full rounded-lg border border-gray-300
                               focus:border-indigo-600 focus:ring-indigo-600">{{ old('alamat', $user->alamat) }}</textarea>
                </div>

                <div class="pt-4 border-t">
                    <button
                        class="px-6 py-2 rounded-lg text-sm font-medium
                               bg-indigo-600 text-white hover:bg-indigo-700">
                        Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>

        {{-- CARD PASSWORD --}}
        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-5">
                Keamanan Akun
            </h2>

            <form action="{{ route('profil.password') }}"
                method="POST"
                class="space-y-4">
                @csrf

                <div>
                    <label class="text-sm font-medium text-gray-700">Password Lama</label>
                    <input type="password" name="password_lama"
                        class="mt-1 w-full rounded-lg border border-gray-300
                               focus:border-red-600 focus:ring-red-600">
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-700">Password Baru</label>
                    <input type="password" name="password_baru"
                        class="mt-1 w-full rounded-lg border border-gray-300
                               focus:border-red-600 focus:ring-red-600">
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-700">Konfirmasi Password</label>
                    <input type="password" name="password_baru_confirmation"
                        class="mt-1 w-full rounded-lg border border-gray-300
                               focus:border-red-600 focus:ring-red-600">
                </div>

                <div class="pt-4 border-t">
                    <button
                        class="w-full px-5 py-2 rounded-lg text-sm font-medium
                               bg-red-600 text-white hover:bg-red-700">
                        Ganti Password
                    </button>
                </div>
            </form>
        </div>

    </div>

</div>

@endsection
