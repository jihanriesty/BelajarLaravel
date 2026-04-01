<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart; // pastikan ada model Cart

class CartController extends Controller
{
    // tampilkan cart
  public function index()
{
    $cartItems = \App\Models\Cart::all();

    return view('member.cart', compact('cartItems'));
}

    // tambah ke cart
    public function store(Request $request)
    {
        Cart::create([
            'nama_barang' => $request->nama_barang,
            'harga_beli' => $request->harga_beli,
            'qty' => 1
        ]);

        return redirect()->back()->with('success', 'Berhasil ditambahkan ke cart');
    }

    // hapus item
    public function destroy($id)
    {
        $item = Cart::findOrFail($id);
        $item->delete();

        return redirect()->back()->with('success', 'Item dihapus');
    }

    // update qty (optional tapi penting)
    public function update(Request $request, $id)
    {
        $item = Cart::findOrFail($id);

        $item->qty = $request->qty;
        $item->save();

        return redirect()->back();
    }
}