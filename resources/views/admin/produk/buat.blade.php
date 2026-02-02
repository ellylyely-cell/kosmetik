@extends('tampilan.tampilanadmin')

@section('title','Tambah Produk')

@section('content')

<div class="max-w-4xl mx-auto">

    {{-- Header --}}
    <div class="rounded-2xl bg-gradient-to-r from-indigo-600 to-purple-600 p-6 mb-6 shadow-lg">
        <h1 class="text-xl font-bold text-white">Tambah Produk</h1>
        <p class="text-indigo-100 text-sm mt-1">
            Masukkan data produk baru dengan lengkap dan benar
        </p>
    </div>

    <form method="POST"
          action="/admin/produk"
          enctype="multipart/form-data"
          class="bg-white rounded-2xl shadow-md p-6 space-y-8">
        @csrf

        {{-- Informasi Produk --}}
        <div>
            <h2 class="text-sm font-semibold text-gray-700 mb-4 uppercase tracking-wide">
                Informasi Produk
            </h2>

            <div class="space-y-5">

                {{-- Nama --}}
                <div>
                    <label class="text-xs text-gray-500">Nama Produk</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                           placeholder="Contoh: Serum Wajah"
                           class="mt-1 w-full rounded-xl border-gray-300
                                  focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    @error('name')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Harga & Stok --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="text-xs text-gray-500">Harga (Rp)</label>
                        <input type="number" name="price" value="{{ old('price') }}"
                               class="mt-1 w-full rounded-xl border-gray-300
                                      focus:ring-2 focus:ring-indigo-500">
                        @error('price')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="text-xs text-gray-500">Stok</label>
                        <input type="number" name="stock" value="{{ old('stock') }}"
                               class="mt-1 w-full rounded-xl border-gray-300
                                      focus:ring-2 focus:ring-indigo-500">
                        @error('stock')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label class="text-xs text-gray-500">Deskripsi Produk</label>
                    <textarea name="description" rows="4"
                              placeholder="Tuliskan deskripsi singkat produk..."
                              class="mt-1 w-full rounded-xl border-gray-300
                                     focus:ring-2 focus:ring-indigo-500">{{ old('description') }}</textarea>
                    @error('description')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </div>

        {{-- Media --}}
        <div>
            <h2 class="text-sm font-semibold text-gray-700 mb-4 uppercase tracking-wide">
                Media Produk
            </h2>

            <div class="border-2 border-dashed border-indigo-300 rounded-xl p-6 text-center">
                <p class="text-sm text-gray-600 mb-3">
                    Upload gambar produk (JPG / PNG)
                </p>

                <input type="file" name="image"
                       class="mx-auto block text-sm text-gray-500
                              file:px-5 file:py-2
                              file:rounded-full
                              file:border-0
                              file:bg-indigo-600
                              file:text-white
                              hover:file:bg-indigo-700">
            </div>

            @error('image')
            <p class="text-xs text-red-600 mt-2">{{ $message }}</p>
            @enderror
        </div>

        {{-- Aksi --}}
        <div class="flex justify-between items-center pt-6 border-t">
            <a href="/admin/produk"
               class="text-sm text-gray-600 hover:text-indigo-600">
                ← Kembali
            </a>

            <button type="submit"
                    class="px-8 py-2.5 rounded-full
                           bg-indigo-600 text-white text-sm font-semibold
                           hover:bg-indigo-700 transition">
                Simpan Produk
            </button>
        </div>

    </form>

</div>

@endsection
