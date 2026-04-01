@extends('layouts.main')

@section('title', 'Tambah Produk')

@section('content')
<div class="bg-[#faf7f2] min-h-screen flex items-center justify-center px-4 py-10">

    <div class="w-full max-w-xl bg-white shadow-lg rounded-xl p-8">

        {{-- Judul --}}
        <h2 class="text-2xl font-semibold text-gray-800 mb-6 text-center">
            Tambah Produk
        </h2>

        <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Nama Produk --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Nama Produk
                </label>
                <input type="text" name="name" value="{{ old('name') }}"
                       class="w-full rounded-lg border-gray-300 px-4 py-2 text-sm
                              focus:border-[#d6bfa7] focus:ring-[#d6bfa7]">
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Harga & Stok --}}
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Harga
                    </label>
                    <input type="number" name="price" value="{{ old('price') }}"
                           class="w-full rounded-lg border-gray-300 px-4 py-2 text-sm
                                  focus:border-[#d6bfa7] focus:ring-[#d6bfa7]">
                    @error('price')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Stok
                    </label>
                    <input type="number" name="stock" value="{{ old('stock') }}"
                           class="w-full rounded-lg border-gray-300 px-4 py-2 text-sm
                                  focus:border-[#d6bfa7] focus:ring-[#d6bfa7]">
                    @error('stock')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Deskripsi --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Deskripsi
                </label>
                <textarea name="description" rows="3"
                          class="w-full rounded-lg border-gray-300 px-4 py-2 text-sm
                                 focus:border-[#d6bfa7] focus:ring-[#d6bfa7]">{{ old('description') }}</textarea>
            </div>

            {{-- Kategori --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Kategori
                </label>
                <select name="category_id"
                        class="w-full rounded-lg border-gray-300 px-4 py-2 text-sm bg-white
                               focus:border-[#d6bfa7] focus:ring-[#d6bfa7]">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->category_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Gambar --}}
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Gambar Produk
                </label>
                <input type="file" name="image"
                       class="w-full text-sm text-gray-600
                              file:mr-3 file:py-2 file:px-4
                              file:rounded-lg file:border-0
                              file:bg-[#f3ede4] file:text-gray-700
                              hover:file:bg-[#e6ddcf]">
            </div>

            {{-- Tombol --}}
            <div class="flex gap-3">
                <a href="{{ route('product.index') }}"
                   class="w-1/2 text-center px-4 py-2 rounded-lg
                          border border-gray-300 text-gray-600
                          hover:bg-gray-100 transition">
                    Kembali
                </a>

                <button type="submit"
                        class="w-1/2 bg-[#d6bfa7] hover:bg-[#c8ad92]
                               text-white font-medium py-2 rounded-lg
                               transition shadow">
                    Simpan
                </button>
            </div>

        </form>
    </div>

</div>
@endsection
