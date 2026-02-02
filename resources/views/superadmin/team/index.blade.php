@extends('tampilan.tampilansuperadmin')

@section('title','Tim Web Developer')

@section('content')

{{-- ALERT --}}
@if(session('success'))
<div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50
            px-5 py-3 text-sm text-emerald-700">
  {{ session('success') }}
</div>
@endif

{{-- HEADER --}}
<div class="mb-8">
  <h1 class="text-2xl font-bold text-gray-800">
    Tim Web Developer
  </h1>
  <p class="text-sm text-gray-500 mt-1">
    Kelola data anggota tim pengembang sistem
  </p>
</div>

{{-- FORM TAMBAH TIM --}}
<div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6 mb-8">
  <h3 class="text-lg font-semibold text-gray-800 mb-5">
    Tambah Anggota Tim
  </h3>

  <form method="POST"
    action="/superadmin/teams"
    class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    @csrf

    <div>
      <label class="block text-xs font-medium text-gray-600 mb-1">Nama</label>
      <input name="nama" required
        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm
               focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">
    </div>

    <div>
      <label class="block text-xs font-medium text-gray-600 mb-1">NIM</label>
      <input name="nim" required
        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm
               focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">
    </div>

    <div>
      <label class="block text-xs font-medium text-gray-600 mb-1">Prodi</label>
      <input name="prodi" required
        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm
               focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">
    </div>

    <div>
      <label class="block text-xs font-medium text-gray-600 mb-1">Kelas</label>
      <input name="kelas" required
        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm
               focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">
    </div>

    <div class="lg:col-span-4 pt-3">
      <button
        class="px-6 py-2 rounded-lg text-sm font-semibold
               bg-indigo-600 text-white hover:bg-indigo-700">
        Simpan Anggota
      </button>
    </div>
  </form>
</div>

{{-- LIST TIM --}}
@if($teams->count() === 0)
<div class="bg-white border border-gray-200 rounded-xl p-8 text-center text-gray-500">
  Belum ada data tim
</div>
@endif

<div class="space-y-6">
@foreach($teams as $t)
<div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6">

  <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

    <div>
      <p class="text-lg font-semibold text-gray-800">
        {{ $t->nama }}
      </p>
      <div class="mt-1 text-sm text-gray-500 flex flex-wrap gap-x-3">
        <span>NIM: <strong>{{ $t->nim }}</strong></span>
        <span>• Prodi: <strong>{{ $t->prodi }}</strong></span>
        <span>• Kelas: <strong>{{ $t->kelas }}</strong></span>
      </div>
    </div>

    <div class="flex items-center gap-3 text-sm">
      <button
        onclick="document.getElementById('edit-{{ $t->id }}').classList.toggle('hidden')"
        class="px-4 py-1.5 rounded-lg font-medium
               border border-indigo-200 text-indigo-600
               hover:bg-indigo-50">
        Edit
      </button>

      <form method="POST"
        action="/superadmin/teams/{{ $t->id }}"
        onsubmit="return confirm('Hapus tim ini?')">
        @csrf
        @method('DELETE')
        <button
          class="px-4 py-1.5 rounded-lg font-medium
                 border border-red-200 text-red-600
                 hover:bg-red-50">
          Hapus
        </button>
      </form>
    </div>

  </div>

  {{-- FORM EDIT --}}
  <div id="edit-{{ $t->id }}"
       class="hidden mt-6 pt-6 border-t border-gray-200">

    <form method="POST"
      action="/superadmin/teams/{{ $t->id }}"
      class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      @csrf
      @method('PUT')

      <input name="nama" value="{{ $t->nama }}" required
        class="rounded-lg border border-gray-300 px-3 py-2 text-sm
               focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">

      <input name="nim" value="{{ $t->nim }}" required
        class="rounded-lg border border-gray-300 px-3 py-2 text-sm
               focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">

      <input name="prodi" value="{{ $t->prodi }}" required
        class="rounded-lg border border-gray-300 px-3 py-2 text-sm
               focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">

      <input name="kelas" value="{{ $t->kelas }}" required
        class="rounded-lg border border-gray-300 px-3 py-2 text-sm
               focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600">

      <div class="lg:col-span-4 flex justify-end pt-3">
        <button
          class="px-6 py-2 rounded-lg text-sm font-semibold
                 bg-indigo-600 text-white hover:bg-indigo-700">
          Update Data
        </button>
      </div>

    </form>
  </div>

</div>
@endforeach
</div>

@endsection
