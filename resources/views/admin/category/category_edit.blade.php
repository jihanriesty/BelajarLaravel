@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
<div class="bg-[#faf7f2] min-h-screen flex items-center justify-center px-4">

    <div class="w-full max-w-md bg-white rounded-xl shadow-lg p-8">
        
        {{-- Judul --}}
        <h2 class="text-2xl font-semibold text-gray-800 mb-6 text-center">
            Edit Kategori
        </h2>

        {{-- Form --}}
        <form action="{{ route('kategori.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Input --}}
            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Nama Kategori
                </label>

                <input type="text"
                       name="category_name"
                       value="{{ old('category_name', $category->category_name) }}"
                       placeholder="Contoh: Elektronik"
                       class="w-full rounded-lg border-gray-300
                              focus:border-[#d6bfa7] focus:ring-[#d6bfa7]
                              text-sm px-4 py-2">

                @error('category_name')
                    <p class="mt-2 text-sm text-red-600">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Tombol --}}
            <div class="flex gap-3">
                {{-- Tombol Kembali --}}
                <a href="{{ route('kategori.index') }}"
                   class="w-1/2 text-center px-4 py-2 rounded-lg
                          border border-gray-300 text-gray-600
                          hover:bg-gray-100 transition">
                    Kembali
                </a>

                {{-- Tombol Update --}}
                <button type="submit"
                        class="w-1/2 bg-[#d6bfa7] hover:bg-[#c8ad92]
                               text-white font-medium py-2 rounded-lg
                               transition shadow">
                    Update
                </button>
            </div>

        </form>
    </div>

</div>
@endsection
