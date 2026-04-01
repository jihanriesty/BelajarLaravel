@extends('layouts.app')

@section('title', 'Data Kategori')

@section('content')
<div class="bg-[#faf7f2] min-h-screen p-8">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-semibold text-gray-800">
            Daftar Kategori
        </h1>

        {{-- Tombol Tambah --}}
        <a href="{{ route('kategori.create') }}"
           class="px-5 py-2 rounded-lg bg-[#d6bfa7] text-white
                  hover:bg-[#c8ad92] transition shadow">
            +Tambah Kategori
        </a>
    </div>

    {{-- Alert sukses --}}
    @if(session('success'))
        <div class="mb-5 p-4 bg-green-100 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tabel --}}
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <table class="w-full text-sm text-left text-gray-700">
            <thead class="bg-[#f3ede4] text-gray-800 uppercase text-xs">
                <tr>
                    <th class="px-6 py-4">No</th>
                    <th class="px-6 py-4">Nama Kategori</th>
                    <th class="px-6 py-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr class="border-b hover:bg-[#faf7f2] transition">
                        <td class="px-6 py-4 font-medium">
                            {{ $loop->iteration }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $category->category_name }}
                        </td>
                         {{-- AKSI --}}
                            <td class="px-5 py-4">
                                <div class="flex gap-2">

                                    {{-- Edit --}}
                                    <a href="{{ route('kategori.edit', $category->id) }}"
                                    class="px-3 py-1 text-sm rounded-lg
                                            bg-[#f3ede4] text-gray-700
                                            hover:bg-[#e6ddcf] transition">
                                        Edit
                                    </a>

                                    {{-- Hapus --}}
                                    <form action="{{ route('kategori.destroy', $category->id) }}"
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
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="text-center py-6 text-gray-500">
                            Belum ada data kategori.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
