@extends('auth.auth')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 px-6">

  <div class="w-full max-w-4xl grid grid-cols-1 lg:grid-cols-2 gap-8">

    {{-- LEFT INFO --}}
    <div class="hidden lg:flex flex-col justify-center p-10 rounded-2xl
                bg-indigo-600 text-white shadow-lg">
      <h1 class="text-4xl font-bold leading-tight">
        Buat Akun Baru
      </h1>
      <p class="mt-4 text-indigo-100">
        Daftar menggunakan <strong>Nama, NIM, dan Password</strong>
        untuk mulai menggunakan aplikasi.
      </p>
      <ul class="mt-6 space-y-3 text-sm">
        <li>✔️ Proses cepat & mudah</li>
        <li>✔️ Data aman</li>
        <li>✔️ Akses penuh fitur aplikasi</li>
      </ul>
    </div>

    {{-- REGISTER FORM --}}
    <div class="bg-white rounded-2xl shadow-lg p-8 sm:p-10">
      <h2 class="text-2xl font-bold text-gray-800 text-center">
        Register Akun
      </h2>
      <p class="text-sm text-gray-500 text-center mt-1">
        Silakan isi data berikut
      </p>

      <form method="POST" action="/register" class="mt-6 space-y-4">
        @csrf

        {{-- NAMA --}}
        <div>
          <label class="block text-sm font-medium text-gray-700">
            Nama Lengkap
          </label>
          <input type="text" name="name" required
            placeholder="Masukkan nama"
            class="mt-1 w-full rounded-lg border border-gray-300
                   px-3 py-2 text-sm
                   focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">
        </div>

        {{-- NIM --}}
        <div>
          <label class="block text-sm font-medium text-gray-700">
            NIM
          </label>
          <input type="text" name="nim" required
            placeholder="Masukkan NIM"
            class="mt-1 w-full rounded-lg border border-gray-300
                   px-3 py-2 text-sm
                   focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">
        </div>

        {{-- PASSWORD --}}
        <div>
          <label class="block text-sm font-medium text-gray-700">
            Password
          </label>
          <input type="password" name="password" required
            placeholder="••••••••"
            class="mt-1 w-full rounded-lg border border-gray-300
                   px-3 py-2 text-sm
                   focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">
        </div>

        {{-- BUTTON --}}
        <button
          class="w-full mt-2 rounded-lg bg-indigo-600
                 py-2.5 text-sm font-semibold text-white
                 hover:bg-indigo-700 transition">
          Daftar
        </button>
      </form>

      <p class="mt-6 text-center text-sm text-gray-500">
        Sudah punya akun?
        <a href="/login"
          class="font-semibold text-indigo-600 hover:underline">
          Login
        </a>
      </p>
    </div>

  </div>
</div>
@endsection
