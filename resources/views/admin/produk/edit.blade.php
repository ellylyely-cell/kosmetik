@extends('tampilan.tampilanadmin')

@section('title','Edit Produk')

@section('content')

<div class="max-w-6xl mx-auto space-y-6">

    {{-- Header --}}
    <div class="bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500
                rounded-3xl p-6 shadow-xl text-white">
        <h1 class="text-2xl font-bold">Edit Produk</h1>
        <p class="text-sm opacity-90 mt-1">
            Perbarui data dan tampilan produk
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Preview Produk --}}
        <div class="bg-white rounded-2xl shadow-md p-5 space-y-4">
            <h3 class="text-sm font-semibold text-gray-700 uppercase">
                Preview Produk
            </h3>

            <div class="flex justify-center">
                @if($product->image)
                    <img src="{{ asset('storage/produk/'.$product->image) }}"
                         class="w-48 h-48 object-cover rounded-2xl shadow">
                @else
                    <div class="w-48 h-48 flex items-center justify-center
                                bg-gray-100 rounded-2xl text-gray-400">
                        Tidak ada gambar
                    </div>
                @endif
            </div>

            <div class="text-center">
                <p class="font-semibold text-gray-800">{{ $product->name }}</p>
                <p class="text-sm text-gray-500">
                    Rp {{ number_format($product->price,0,',','.') }}
                </p>
                <p class="text-xs text-gray-400 mt-1">
                    Stok: {{ $product->stock }}
                </p>
            </div>

            {{-- Hapus --}}
            <form method="POST"
                  action="/admin/produk/{{ $product->id }}"
                  onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                @csrf
                @method('DELETE')

                <button class="w-full mt-4 py-2 rounded-xl
                               bg-red-50 text-red-600 text-sm font-semibold
                               hover:bg-red-100 transition">
                    Hapus Produk
                </button>
            </form>
        </div>

        {{-- Form Edit --}}
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-md p-6">

            <form method="POST"
                  action="/admin/produk/{{ $product->id }}"
                  enctype="multipart/form-data"
                  class="space-y-6">
                @csrf
                @method('PUT')

                {{-- Nama --}}
                <div>
                    <label class="text-xs text-gray-500">Nama Produk</label>
                    <input type="text" name="name"
                           value="{{ old('name',$product->name) }}"
                           class="mt-1 w-full rounded-xl border-gray-300
                                  focus:ring-2 focus:ring-indigo-500">
                    @error('name')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Harga & Stok --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="text-xs text-gray-500">Harga</label>
                        <input type="number" name="price"
                               value="{{ old('price',$product->price) }}"
                               class="mt-1 w-full rounded-xl border-gray-300
                                      focus:ring-2 focus:ring-indigo-500">
                        @error('price')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="text-xs text-gray-500">Stok</label>
                        <input type="number" name="stock"
                               value="{{ old('stock',$product->stock) }}"
                               class="mt-1 w-full rounded-xl border-gray-300
                                      focus:ring-2 focus:ring-indigo-500">
                        @error('stock')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label class="text-xs text-gray-500">Deskripsi</label>
                    <textarea name="description" rows="4"
                              class="mt-1 w-full rounded-xl border-gray-300
                                     focus:ring-2 focus:ring-indigo-500">{{ old('description',$product->description) }}</textarea>
                    @error('description')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Gambar --}}
                <div>
                    <label class="text-xs text-gray-500">Ganti Gambar</label>
                    <input type="file" name="image"
                           class="mt-2 block w-full text-sm text-gray-500
                                  file:px-5 file:py-2
                                  file:rounded-full
                                  file:border-0
                                  file:bg-indigo-600
                                  file:text-white
                                  hover:file:bg-indigo-700">
                    @error('image')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tombol --}}
                <div class="flex justify-between items-center pt-6 border-t">
                    <a href="/admin/produk"
                       class="text-sm text-gray-500 hover:text-indigo-600">
                        ← Kembali
                    </a>

                    <button type="submit"
                            class="px-8 py-2.5 rounded-full
                                   bg-indigo-600 text-white text-sm font-semibold
                                   hover:bg-indigo-700 transition">
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection
