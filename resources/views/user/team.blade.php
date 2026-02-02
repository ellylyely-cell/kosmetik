@extends('tampilan.tampilan')

@section('title','Tim Web Developer')

@section('content')

<div class="max-w-7xl mx-auto space-y-10">

    {{-- HEADER --}}
    <div class="text-center">
        <h2 class="text-3xl font-bold text-gray-800">
            Tim Web Developer
        </h2>
        <p class="text-sm text-gray-500 mt-2">
            Orang-orang hebat di balik pengembangan sistem ini
        </p>
    </div>

    {{-- LIST TIM --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

        @forelse($teams as $t)
        <div class="bg-white border border-gray-200 rounded-2xl
                    shadow-sm hover:shadow-lg transition
                    p-6 group">

            <div class="flex flex-col items-center text-center">

                {{-- AVATAR --}}
                <div class="relative mb-4">
                    <div class="w-24 h-24 rounded-full
                                bg-gradient-to-br from-indigo-500 to-indigo-700
                                flex items-center justify-center
                                text-white text-3xl font-bold
                                shadow-md">
                        {{ strtoupper(substr($t->nama,0,1)) }}
                    </div>
                </div>

                {{-- NAMA --}}
                <h3 class="text-lg font-semibold text-gray-800 group-hover:text-indigo-600 transition">
                    {{ $t->nama }}
                </h3>

                {{-- NIM --}}
                <p class="text-sm text-gray-500 mt-1">
                    NIM: {{ $t->nim }}
                </p>

                {{-- INFO --}}
                <div class="mt-5 w-full rounded-xl bg-gray-50 p-4 space-y-2 text-sm">

                    <div class="flex justify-between">
                        <span class="text-gray-500">Program Studi</span>
                        <span class="font-medium text-gray-800">
                            {{ $t->prodi }}
                        </span>
                    </div>

                    <div class="flex justify-between">
                        <span class="text-gray-500">Kelas</span>
                        <span class="font-medium text-gray-800">
                            {{ $t->kelas }}
                        </span>
                    </div>

                </div>

            </div>
        </div>
        @empty
        {{-- EMPTY STATE --}}
        <div class="col-span-full bg-white border border-gray-200
                    rounded-2xl p-14 text-center shadow-sm">
            <p class="text-sm text-gray-500">
                Belum ada data tim web developer
            </p>
        </div>
        @endforelse

    </div>

</div>

@endsection
