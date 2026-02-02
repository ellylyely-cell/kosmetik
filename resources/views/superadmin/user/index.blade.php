@extends('tampilan.tampilansuperadmin')

@section('title','Manajemen User')

@section('content')

{{-- HEADER --}}
<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-800">
        Manajemen User
    </h1>
    <p class="text-sm text-gray-500 mt-1">
        Atur hak akses dan peran pengguna sistem
    </p>
</div>

<div class="bg-white border border-gray-200 rounded-2xl shadow-sm">

    {{-- TABLE --}}
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-indigo-50 text-indigo-700">
                <tr>
                    <th class="px-6 py-4 text-left font-semibold">Nama</th>
                    <th class="px-6 py-4 text-left font-semibold">NIM</th>
                    <th class="px-6 py-4 text-left font-semibold">Role</th>
                    <th class="px-6 py-4 text-center font-semibold">Pengaturan</th>
                </tr>
            </thead>

            <tbody class="divide-y">
                @forelse($users as $u)
                <tr class="hover:bg-gray-50 transition">

                    {{-- NAMA --}}
                    <td class="px-6 py-4">
                        <p class="font-medium text-gray-800">
                            {{ $u->name }}
                        </p>
                    </td>

                    {{-- NIM --}}
                    <td class="px-6 py-4 text-gray-600">
                        {{ $u->nim }}
                    </td>

                    {{-- ROLE --}}
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center gap-1
                                     px-3 py-1 rounded-full text-xs font-semibold
                          {{ $u->role === 'superadmin'
                              ? 'bg-red-100 text-red-700'
                              : ($u->role === 'admin'
                                  ? 'bg-indigo-100 text-indigo-700'
                                  : 'bg-emerald-100 text-emerald-700') }}">
                            {{ strtoupper($u->role) }}
                        </span>
                    </td>

                    {{-- AKSI --}}
                    <td class="px-6 py-4 text-center">
                        @if($u->role !== 'superadmin')
                        <form method="POST"
                            action="/superadmin/users/{{ $u->id }}/role"
                            class="inline-flex items-center gap-2">
                            @csrf

                            <select name="role"
                                onchange="this.form.submit()"
                                class="rounded-lg border border-gray-300
                                       bg-white px-3 py-1.5 text-xs
                                       focus:border-indigo-600
                                       focus:ring-1 focus:ring-indigo-600">
                                <option disabled selected>Ubah Role</option>
                                <option value="user">User</option>
                                <option value="admin">Admin</option>
                            </select>
                        </form>
                        @else
                        <span class="inline-flex px-3 py-1 rounded-full
                                     bg-gray-100 text-gray-500
                                     text-xs font-medium italic">
                            Tidak dapat diubah
                        </span>
                        @endif
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="4"
                        class="px-6 py-10 text-center text-gray-500">
                        Tidak ada data user
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
