@extends('layouts.member')

@section('content')

<div class="space-y-6">

    {{-- JUDUL --}}
    <div>
        <h1 class="text-2xl font-semibold">
            Dashboard Member
        </h1>
        <p class="text-gray-600">
            Selamat datang, {{ auth()->user()->name }}
        </p>
    </div>

    {{-- INFO --}}
    <div class="bg-white rounded-lg p-6 shadow space-y-3">
        <p>
            Di halaman ini kamu bisa:
        </p>
        <ul class="list-disc list-inside text-gray-700 space-y-1">
            <li>Melihat produk terbaru</li>
            <li>Mengelola keranjang belanja</li>
            <li>Melihat riwayat pesanan</li>
            <li>Mengatur profil akun</li>
        </ul>
    </div>

    {{-- CATATAN --}}
    <div class="bg-cream-50 bg-[#FAF7F2] rounded-lg p-6">
        <p class="text-gray-700">
             Semua fitur akan muncul setelah kamu mulai berbelanja.
        </p>
        <p class="text-gray-500 text-sm mt-1">
            Gunakan menu di atas untuk berpindah halaman.
        </p>
    </div>

</div>

@endsection
