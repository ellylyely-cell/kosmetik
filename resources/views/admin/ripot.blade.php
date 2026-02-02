@extends('tampilan.tampilanadmin')

@section('title','Keluhan User')

@section('content')

<div class="max-w-4xl mx-auto space-y-6">

  {{-- Empty State --}}
  @if($ripots->count() === 0)
  <div class="bg-white border border-gray-200 rounded-2xl p-10 text-center">
    <p class="text-gray-500 text-sm">
      📭 Belum ada keluhan dari user
    </p>
  </div>
  @endif

  {{-- List Keluhan --}}
  @foreach($ripots as $r)
  <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6">

    {{-- Header --}}
    <div class="flex justify-between items-start mb-4">
      <div>
        <h3 class="font-semibold text-gray-800">
          {{ $r->user->name }}
        </h3>
        <span class="inline-flex mt-1 px-3 py-1 text-xs font-medium rounded-full
          {{ $r->status === 'pending'
              ? 'bg-amber-100 text-amber-700'
              : 'bg-emerald-100 text-emerald-700' }}">
          {{ ucfirst($r->status) }}
        </span>
      </div>

      {{-- Hapus --}}
      @if($r->balasan)
      <form method="POST"
        action="/admin/ripot/{{ $r->id }}"
        onsubmit="return confirm('Hapus keluhan ini?')">
        @csrf
        @method('DELETE')
        <button
          class="text-xs px-3 py-1.5 rounded-lg
                 border border-red-200 text-red-600
                 hover:bg-red-50">
          Hapus
        </button>
      </form>
      @endif
    </div>

    {{-- Pesan User --}}
    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 text-sm text-gray-700">
      {{ $r->pesan }}
    </div>

    {{-- Form Balasan --}}
    @if(!$r->balasan)
    <form method="POST" action="/admin/ripot/{{ $r->id }}" class="mt-4 space-y-3">
      @csrf

      <textarea
        name="balasan"
        rows="3"
        required
        placeholder="Tulis balasan untuk user..."
        class="w-full rounded-lg border border-gray-300
               px-3 py-2 text-sm
               focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600"></textarea>

      <div class="flex justify-end">
        <button
          class="px-4 py-2 rounded-lg text-sm font-medium
                 bg-indigo-600 text-white hover:bg-indigo-700">
          Kirim Balasan
        </button>
      </div>
    </form>

    {{-- Balasan Admin --}}
    @else
    <div class="mt-4 rounded-lg border border-emerald-200 bg-emerald-50 p-4">
      <p class="text-xs font-semibold text-emerald-700 uppercase">
        Balasan Admin
      </p>
      <p class="text-sm text-gray-700 mt-1">
        {{ $r->balasan }}
      </p>
    </div>
    @endif

  </div>
  @endforeach

</div>

@endsection
