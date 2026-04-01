<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
{
    $categories = Category::all();
    return view('category.index', compact('categories'));
}

    public function create()
    {
        return view('category.category_form');
    }

  public function store(Request $request)
{
    $request->validate(
        [
            'category_name' => 'required|string|max:255|unique:categories,category_name',
        ],
        [
            'category_name.required' => 'Nama kategori wajib diisi.',
            'category_name.unique' => 'Nama kategori sudah ada.',
        ]
    );

    Category::create([
        'category_name' => $request->category_name
    ]);

    return redirect()->route('kategori.index');
}

 public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('category.category_edit', compact('category'));
    }


    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'category_name' => 'required|string|max:255|unique:categories,category_name,' . $category->id,
        ], [
            'category_name.required' => 'Nama kategori wajib diisi',
            'category_name.unique'   => 'Nama kategori sudah dipakai',
        ]);

        $category->update([
            'category_name' => $request->category_name,
        ]);

        return redirect()->route('kategori.index')
                         ->with('success', 'Kategori berhasil diupdate');
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->route('kategori.index')
                         ->with('success', 'Kategori berhasil dihapus');
    }

}
