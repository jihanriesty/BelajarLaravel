@extends('layouts.main')

@section('title', 'Daftar Barang')

@section('content')
<div class="bg-[#faf7f2] font-sans min-h-screen">

    {{-- Header --}}
    <div class="flex items-center justify-between px-8 py-6">
        <h1 class="text-3xl font-bold text-gray-800"> Daftar Barang</h1>

        {{-- Tombol Create --}}
        <a href="{{ route('product.create') }}"
           class="bg-[#d6bfa7] hover:bg-[#c8ad92] text-white px-5 py-2 rounded-lg shadow transition">
            + Tambah Barang
        </a>
    </div>

    {{-- Tabel --}}
    <div class="px-8 pb-10">
        <div class="overflow-x-auto bg-white shadow-lg rounded-xl">
            <table class="w-full text-sm text-left text-gray-700">
                <thead class="text-xs uppercase bg-[#f3ede4] text-gray-800">
                    <tr>
                        <th class="px-5 py-4">No</th>
                        <th class="px-5 py-4">Nama Barang</th>
                        <th class="px-5 py-4">Kategori</th>
                        <th class="px-5 py-4">Deskripsi</th>
                        <th class="px-5 py-4">Harga</th>
                        <th class="px-5 py-4">Stok</th>
                        <th class="px-5 py-4">Foto</th>
                        <th class="px-5 py-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                         <tr class="border-b hover:bg-[#faf7f2] transition">
                            <td class="px-5 py-4 font-semibold">
                                {{ $loop->iteration }}
                            </td>
                            <td class="px-5 py-4">
                                {{ $product->name }}
                            </td>
                            <td class="px-5 py-4">
                                {{ $product->category->category_name }}
                            </td>
                            <td class="px-5 py-4">
                                {{ $product->description }}
                            </td>
                            <td class="px-5 py-4 font-medium text-green-700">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4">
                                {{ $product->stock }}
                            </td>
                            <td class="px-5 py-4">
                                <img src="{{ asset('storage/' . $product->image) }}"
                                    class="w-16 h-16 object-cover rounded-lg border border-gray-300"
                                    alt="Foto Barang">
                            </td>

                            {{-- AKSI --}}
                            <td class="px-5 py-4">
                                <div class="flex gap-2">

                                    {{-- Edit --}}
                                    <a href="{{ route('product.edit', $product->id) }}"
                                    class="px-3 py-1 text-sm rounded-lg
                                            bg-[#f3ede4] text-gray-700
                                            hover:bg-[#e6ddcf] transition">
                                        Edit
                                    </a>

                                    {{-- Hapus --}}
                                    <form action="{{ route('product.destroy', $product->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="px-3 py-1 text-sm rounded-lg
                                                    bg-red-100 text-red-700
                                                    hover:bg-red-200 transition">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-8 text-gray-500">
                                Belum ada data produk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
