<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function viewproduct()
    {
        $products = Product::all();
        return view('admin.product', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.product_form', compact('categories'));
    }

   public function store(Request $request)
{
    $request->validate(
        [
            'name'  => 'required|string|max:255|unique:products,name',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ],
        [
            'name.required' => 'Nama produk wajib diisi.',
            'name.unique' => 'Nama produk sudah ada.',
            'price.required' => 'Harga wajib diisi.',
            'price.min' => 'Harga tidak boleh minus.',
            'stock.required' => 'Stok wajib diisi.',
            'stock.min' => 'Stok tidak boleh minus.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori tidak valid.',
            'image.image' => 'File harus berupa gambar.',
        ]
    );

    $imageName = $request->hasFile('image')
        ? $request->image->store('image', 'public')
        : null;

    Product::create([
        'name'  => $request->name,
        'price' => $request->price,
        'stock' => $request->stock,
        'description' => $request->description,
        'category_id' => $request->category_id,
        'image' => $imageName,
    ]);

  return redirect()->route('product.index')
    ->with('success', 'Produk berhasil ditambahkan');

}

public function edit($id)
{
    $product = Product::findOrFail($id);
    $categories = Category::all();

    return view('product.edit', compact('product', 'categories'));
}


public function update(Request $request, $id)
{
    $request->validate(
        [
            'name'        => 'required|string|max:255|unique:products,name,' . $id,
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]
    );

    $product = Product::findOrFail($id);

 
    if ($request->hasFile('image')) {
        $imageName = $request->image->store('image', 'public');
        $product->image = $imageName;
    }

    
    $product->update([
        'name' => $request->name,
        'price' => $request->price,
        'stock' => $request->stock,
        'description' => $request->description,
        'category_id' => $request->category_id,
    ]);

    return redirect()->route('product.index')
        ->with('success', 'Produk berhasil diupdate');
}



public function destroy($id)
{
    $product = Product::findOrFail($id);
    $product->delete();

    return redirect()->route('product.index')
                     ->with('success', 'Produk berhasil dihapus');
}


}
