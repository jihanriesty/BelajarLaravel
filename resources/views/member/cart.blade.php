@extends('layouts.member')

@section('content')

<div class="bg-[#f6f1eb] min-h-screen py-12">
    <div class="max-w-5xl mx-auto px-6">

        <h1 class="text-2xl font-light mb-10 tracking-wide">Cart</h1>

        <div class="bg-white shadow-sm">
            <table class="w-full text-sm">
                <thead class="border-b">
                    <tr class="text-left">
                        <th class="p-4">Product</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($cartItems as $item)
                    <tr class="border-b">
                        <td class="p-4">{{ $item->nama_barang }}</td>
                        <td>Rp {{ number_format($item->harga_beli) }}</td>
                        <td>{{ $item->qty }}</td>
                        <td>Rp {{ number_format($item->harga_beli * $item->qty) }}</td>
                        <td>
                            <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-400 hover:text-red-600">Remove</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center p-4">Cart kosong</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="flex justify-end mt-6">
            <div class="bg-white p-6 w-80 shadow-sm">
                <p class="flex justify-between mb-3">
                    <span>Total</span>
                    <span>
                        Rp {{ number_format($cartItems->sum(fn($item) => $item->harga_beli * $item->qty)) }}
                    </span>
                </p>

                <button class="w-full border border-gray-800 py-3 text-xs uppercase tracking-widest hover:bg-gray-800 hover:text-white transition">
                    Checkout
                </button>
            </div>
        </div>

    </div>
</div>

@endsection