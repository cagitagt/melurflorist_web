<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Http\Requests\ProductRequest; 

class ProductController extends Controller
{

    // Menampilkan produk ke user
    public function indexUser()
    {
        $produk = Product::get();
        return view('user.catalog', compact('produk'));
        // return view('user.productList');
    }

    // ADMIN 

    // Menampilkan daftar produk
    public function indexAdmin()
    {
        $produk = Product::get();
        return view('admin.index', compact('produk'));
    }

    // Form tambah produk
    public function create()
    {
        return view('admin.create');
    }

    // Simpan produk baru
    public function submit(ProductRequest $request)
    {
        $produk = new Product();
        $produk->nama = $request->nama;
        $produk->harga = $request->harga;
        $produk->stok = $request->stok;
        $produk->deskripsi = $request->deskripsi;

        // Upload gambar 
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('produk', 'public');
            $produk->image = $path;
        }

        $produk->save();
        return redirect()->route('admin.index');
    }

    // Form edit produk
    public function edit($id)
    {
        $produk = Product::findOrFail($id);
        return view('admin.edit', compact('produk'));
    }

    // Update produk
    public function update(ProductRequest $request, $id)
    {
        $produk = Product::findOrFail($id);
        $produk->nama = $request->nama;
        $produk->harga = $request->harga;
        $produk->stok = $request->stok;
        $produk->deskripsi = $request->deskripsi;

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('produk', 'public');
            $produk->image = $path;
        }

        $produk->save();
        return redirect()->route('admin.index');
    }

    // Hapus produk
    public function delete($id)
    {
        $produk = Product::findOrFail($id);
        $produk->delete();
        return redirect()->route('admin.index');
    }
}
