<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function dashboard()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses khusus Administrator.');
        }

        $categories = Category::orderBy('nama_kategori')->get();
        $products = Product::with('category')->latest()->get();

        return view('admin.dashboard', compact('categories', 'products'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:categories,nama_kategori',
        ]);

        Category::create([
            'nama_kategori' => $request->nama_kategori,
            'slug'          => Str::slug($request->nama_kategori),
        ]);

        return back()->with('success', 'Kategori instrumen baru berhasil ditambahkan.');
    }

    public function destroyCategory(Category $category)
    {
        $category->delete();
        return back()->with('success', 'Kategori berhasil dihapus.');
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'category_id'  => 'required|exists:categories,id',
            'nama_produk'  => 'required|string|max:255',
            'harga_awal'   => 'required|numeric|min:0',
            'harga_diskon' => 'nullable|numeric|min:0',
            'stok'         => 'required|integer|min:0',
            'gambar'       => 'nullable|string|max:500',
            'gambar_file'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'deskripsi'    => 'required|string',
        ]);

        $gambarPath = $request->gambar;

        if ($request->hasFile('gambar_file')) {
            $file = $request->file('gambar_file');
            $filename = time() . '_' . Str::slug($request->nama_produk) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/products'), $filename);
            $gambarPath = '/images/products/' . $filename;
        }

        Product::create([
            'category_id'  => $request->category_id,
            'nama_produk'  => $request->nama_produk,
            'harga_awal'   => $request->harga_awal,
            'harga_diskon' => $request->harga_diskon ?: null,
            'stok'         => $request->stok,
            'gambar'       => $gambarPath,
            'deskripsi'    => $request->deskripsi,
        ]);

        return back()->with('success', 'Produk instrumen baru berhasil ditambahkan ke katalog.');
    }

    public function updateProduct(Request $request, Product $product)
    {
        $request->validate([
            'category_id'  => 'required|exists:categories,id',
            'nama_produk'  => 'required|string|max:255',
            'harga_awal'   => 'required|numeric|min:0',
            'harga_diskon' => 'nullable|numeric|min:0',
            'stok'         => 'required|integer|min:0',
            'gambar'       => 'nullable|string|max:500',
            'gambar_file'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'deskripsi'    => 'required|string',
        ]);

        $gambarPath = $request->filled('gambar') ? $request->gambar : $product->gambar;

        if ($request->hasFile('gambar_file')) {
            $file = $request->file('gambar_file');
            $filename = time() . '_' . Str::slug($request->nama_produk) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/products'), $filename);
            $gambarPath = '/images/products/' . $filename;
        }

        $product->update([
            'category_id'  => $request->category_id,
            'nama_produk'  => $request->nama_produk,
            'harga_awal'   => $request->harga_awal,
            'harga_diskon' => $request->harga_diskon ?: null,
            'stok'         => $request->stok,
            'gambar'       => $gambarPath,
            'deskripsi'    => $request->deskripsi,
        ]);

        return back()->with('success', 'Data & foto produk "' . $product->nama_produk . '" berhasil diperbarui.');
    }

    public function destroyProduct(Product $product)
    {
        $product->delete();
        return back()->with('success', 'Produk berhasil dihapus dari katalog.');
    }
}