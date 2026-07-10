<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')
                    ->latest()
                    ->paginate(10);

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required',
            'nama_produk' => 'required|max:255',
            'jenis_kaca' => 'required',
            'ketebalan' => 'required|numeric',
            'harga' => 'required|numeric',
            'stok' => 'required|integer',
            'berat' => 'required|numeric',
            'status' => 'required',
            'deskripsi' => 'nullable',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $gambar = null;

        if ($request->hasFile('gambar')) {

            $gambar = $request->file('gambar')
                        ->store('products','public');

        }

        Product::create([

            'category_id' => $request->category_id,

            'nama_produk' => $request->nama_produk,

            'slug' => Str::slug($request->nama_produk),

            'jenis_kaca' => $request->jenis_kaca,

            'ketebalan' => $request->ketebalan,

            'harga' => $request->harga,

            'stok' => $request->stok,

            'berat' => $request->berat,

            'status' => $request->status,

            'deskripsi' => $request->deskripsi,

            'gambar' => $gambar,

        ]);

        return redirect()
            ->route('admin.products.index')
            ->with('success','Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();

        return view('admin.products.edit', compact('product','categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'category_id'=>'required',
            'nama_produk'=>'required|max:255',
            'jenis_kaca'=>'required',
            'ketebalan'=>'required|numeric',
            'harga'=>'required|numeric',
            'stok'=>'required|integer',
            'berat'=>'required|numeric',
            'status'=>'required',
            'deskripsi'=>'nullable'
        ]);

        $data = $request->except('_token','_method');

        $data['slug'] = Str::slug($request->nama_produk);

        if($request->hasFile('gambar')){

            $data['gambar']=$request->file('gambar')
                ->store('products','public');

        }

        $product->update($data);

        return redirect()
            ->route('admin.products.index')
            ->with('success','Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success','Produk berhasil dihapus.');
    }
}