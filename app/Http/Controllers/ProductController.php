<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Category;

class ProductController extends Controller
{
    // Menampilkan daftar barang (Read)
    public function index()
    {
        $products = Product::all();
        return view('dashboard', compact('products'));
    }

    // Menampilkan form tambah
    public function create()
    {
        return view('produk_create');
    }

    // Menyimpan barang baru (Create)
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required',
            'stok' => 'required',
            'harga' => 'required',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $gambar = null;

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar')->store('produk', 'public');
        }

        Product::create([
            'nama_barang' => $request->nama_barang,
            'stok' => $request->stok,
            'harga' => $request->harga,
            'gambar' => $gambar
        ]);

        return redirect()->route('dashboard')->with('success', 'Data berhasil ditambah');
    }

    // Menampilkan form edit
    public function edit($id)
{
    $product = Product::findOrFail($id);
    $categories = Category::all(); // ambil semua kategori

    return view('produk_edit', compact('product', 'categories'));
}

    // Mengupdate data (Update)
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $data = [
            'nama_barang' => $request->nama_barang,
            'stok' => $request->stok,
            'harga' => $request->harga
        ];

        if ($request->hasFile('gambar')) {

            if ($product->gambar && Storage::disk('public')->exists($product->gambar)) {
                Storage::disk('public')->delete($product->gambar);
            }

            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        $product->update($data);

        return redirect()->route('dashboard')->with('success', 'Data berhasil diupdate');
    }

    // Menghapus data (Delete)
    public function destroy($id)
    {
        Product::findOrFail($id)->delete();
        return redirect()->route('dashboard')->with('success', 'Barang berhasil dihapus!');
    }
}