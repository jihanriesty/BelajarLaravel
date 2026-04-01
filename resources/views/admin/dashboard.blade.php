@extends('layouts.main')

@section('content')

<div class="space-y-6">

    <!-- Title -->
    <div>
        <h1 class="text-2xl font-bold text-[#5c3d2e]">Dashboard Admin</h1>
        <p class="text-sm text-gray-500">Selamat datang di panel admin</p>
    </div>

    <!-- Statistik -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- Total Produk -->
        <div class="bg-white rounded-2xl shadow p-6 border-l-4 border-[#5c3d2e]">
            <h2 class="text-sm text-gray-500">Total Produk</h2>
            <p class="text-2xl font-bold text-[#5c3d2e] mt-2">
                {{ $totalProduk ?? 0 }}
            </p>
        </div>

        <!-- Total User -->
        <div class="bg-white rounded-2xl shadow p-6 border-l-4 border-[#e6c9a8]">
            <h2 class="text-sm text-gray-500">Total User</h2>
            <p class="text-2xl font-bold text-[#5c3d2e] mt-2">
                {{ $totalUser ?? 0 }}
            </p>
        </div>

        <!-- Total Transaksi -->
        <div class="bg-white rounded-2xl shadow p-6 border-l-4 border-[#d9b894]">
            <h2 class="text-sm text-gray-500">Total Transaksi</h2>
            <p class="text-2xl font-bold text-[#5c3d2e] mt-2">
                {{ $totalTransaksi ?? 0 }}
            </p>
        </div>

    </div>

    <!-- Menu Cepat -->
    <div class="bg-white rounded-2xl shadow p-6">
        <h2 class="text-lg font-semibold text-[#5c3d2e] mb-4">Menu Cepat</h2>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">

            <a href="#" class="bg-[#5c3d2e] text-white p-4 rounded-xl text-center hover:bg-[#4a2f23] transition">
                Kelola Produk
            </a>

            <a href="#" class="bg-[#e6c9a8] text-[#5c3d2e] p-4 rounded-xl text-center hover:bg-[#d9b894] transition">
                Kelola User
            </a>

            <a href="#" class="bg-[#d9b894] text-[#5c3d2e] p-4 rounded-xl text-center hover:bg-[#cfae85] transition">
                Transaksi
            </a>

            <a href="#" class="bg-gray-200 text-gray-700 p-4 rounded-xl text-center hover:bg-gray-300 transition">
                Laporan
            </a>

        </div>
    </div>

    <!-- Table Produk -->
    <div class="bg-white rounded-2xl shadow p-6">
        <h2 class="text-lg font-semibold text-[#5c3d2e] mb-4">Produk Terbaru</h2>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#f6f1eb] text-[#5c3d2e]">
                    <tr>
                        <th class="p-3">Nama</th>
                        <th class="p-3">Harga</th>
                        <th class="p-3">Stok</th>
                        <th class="p-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($produk ?? [] as $item)
                    <tr class="border-b">
                        <td class="p-3">{{ $item->nama }}</td>
                        <td class="p-3">Rp {{ number_format($item->harga) }}</td>
                        <td class="p-3">{{ $item->stok }}</td>
                        <td class="p-3 space-x-2">
                            <a href="#" class="text-blue-500 hover:underline">Edit</a>
                            <a href="#" class="text-red-500 hover:underline">Hapus</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="p-3 text-center text-gray-500">
                            Belum ada produk
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection