@extends('auth.auth')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-600 px-6">

    <!-- Card -->
    <div class="relative w-full max-w-md bg-white/90 backdrop-blur rounded-2xl shadow-2xl p-8">

        <!-- Header -->
        <div class="text-center mb-8">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-indigo-600 text-white text-xl font-bold">
                🔐
            </div>
            <h2 class="mt-4 text-3xl font-bold text-gray-900">Masuk</h2>
            <p class="mt-1 text-sm text-gray-600">
                Login menggunakan akun Anda
            </p>
        </div>

        <!-- Error -->
        @if(session('error'))
            <div class="mb-4 rounded-md bg-red-50 p-3 text-sm text-red-600 text-center">
                {{ session('error') }}
            </div>
        @endif

        <!-- Form -->
        <form method="POST" action="/login" class="space-y-5">
            @csrf

            <!-- NIM -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">NIM</label>
                <input
                    type="text"
                    name="nim"
                    required
                    placeholder="Masukkan NIM"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2
                           focus:border-indigo-600 focus:ring-2 focus:ring-indigo-200">
            </div>

            <!-- Password -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <div class="relative">
                    <input
                        type="password"
                        name="password"
                        id="password"
                        required
                        placeholder="••••••••"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 pr-12
                               focus:border-indigo-600 focus:ring-2 focus:ring-indigo-200">

                    <button
                        type="button"
                        onclick="togglePassword()"
                        class="absolute inset-y-0 right-0 flex items-center px-4 text-gray-400 hover:text-indigo-600">
                        👁
                    </button>
                </div>
            </div>

            <!-- Button -->
            <button
                type="submit"
                class="w-full rounded-lg bg-indigo-600 py-2.5 text-white font-semibold
                       hover:bg-indigo-700 transition duration-200">
                Login
            </button>
        </form>

        <!-- Footer -->
        <p class="mt-6 text-center text-sm text-gray-600">
            Belum punya akun?
            <a href="/register" class="font-semibold text-indigo-600 hover:underline">
                Daftar sekarang
            </a>
        </p>
    </div>
</div>

<script>
    function togglePassword() {
        const input = document.getElementById('password');
        input.type = input.type === 'password' ? 'text' : 'password';
    }
</script>
@endsection
