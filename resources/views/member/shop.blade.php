@extends('layouts.member')

@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-semibold">Shop</h1>
    <p class="text-gray-600">Produk terbaru kami</p>
</div>

{{-- NOTIF --}}
@if(session('success'))
    <div class="mb-4 text-green-600 text-sm">
        {{ session('success') }}
    </div>
@endif

@if($products->count())
<div class="max-w-3xl mx-auto">
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-3 gap-2">

    @foreach($products as $product)
        <div class="bg-white rounded-md shadow-sm p-3 text-sm">

            {{-- IMAGE (diperkecil) --}}
            <div class="h-20 bg-[#EFE6D8] rounded mb-2 flex items-center justify-center overflow-hidden">
                @if($product->image)
                    <img
                        src="{{ asset('storage/'.$product->image) }}"
                        class="h-full w-full object-cover"
                        alt="{{ $product->name }}"
                    >
                @else
                    <span class="text-gray-400 text-xs">No Image</span>
                @endif
            </div>

            {{-- NAME --}}
            <h2 class="font-medium leading-tight line-clamp-2">
                {{ $product->name }}
            </h2>

            {{-- PRICE --}}
            <p class="text-xs text-gray-500 mt-1">
                Rp {{ number_format($product->price,0,',','.') }}
            </p>

            {{-- ADD TO CART --}}
            <form action="{{ route('cart.store') }}" method="POST">
                @csrf
                <input type="hidden" name="nama_barang" value="{{ $product->name }}">
                <input type="hidden" name="harga_beli" value="{{ $product->price }}">

                <button
                    type="submit"
                    class="mt-2 w-full bg-[#D6C8B6] hover:bg-[#CBBBA8] text-xs py-1.5 rounded">
                    Add to Cart
                </button>
            </form>

        </div>
    @endforeach

</div>
@else
<p class="text-gray-500">Belum ada produk.</p>
@endif

@endsection