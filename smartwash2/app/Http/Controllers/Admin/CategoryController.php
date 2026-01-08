<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('id', 'desc')->paginate(10);
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'unit'  => 'required|string|max:50',
        ]);

        Category::create([
            'name'  => $request->name,
            'price' => $request->price,
            'unit'  => $request->unit,
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori berhasil ditambahkan');
    }

    public function edit($id)
{
    $category = Category::findOrFail($id);
    return view('admin.categories.edit', compact('category'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'name'  => 'required|string|max:255',
        'price' => 'required|numeric|min:0',
        'unit'  => 'required|string|max:50',
    ]);

    Category::where('id', $id)->update([
        'name'  => $request->name,
        'price' => $request->price,
        'unit'  => $request->unit,
    ]);

    return redirect()
        ->route('admin.categories.index')
        ->with('success', 'Kategori berhasil diupdate');
}

public function destroy($id)
{
    // PROTEKSI: kalau kategori dipakai order
    $used = \DB::table('order_details')
        ->where('category_id', $id)
        ->exists();

    if ($used) {
        return back()->with('error', 'Kategori tidak bisa dihapus karena sudah dipakai pesanan');
    }

    Category::destroy($id);

    return back()->with('success', 'Kategori berhasil dihapus');
}

}
