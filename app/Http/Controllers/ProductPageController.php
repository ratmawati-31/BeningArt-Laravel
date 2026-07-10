<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductPageController extends Controller
{
    // Halaman semua produk
    public function index(Request $request)
{
    $products = Product::with('category')
        ->where('status','Aktif')
        ->when($request->search, function($query) use ($request){
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_produk', 'like', '%'.$search.'%')
                  ->orWhere('jenis_kaca', 'like', '%'.$search.'%')
                  ->orWhereHas('category', function($qCat) use ($search) {
                      $qCat->where('nama_kategori', 'like', '%'.$search.'%');
                  });
            });
        })
        ->latest()
        ->paginate(8);

    $categories = Category::has('products')->get();

    return view('user.products.index', compact(
        'products',
        'categories'
    ));
}

    // Produk berdasarkan kategori
    public function category(Category $category)
    {
        $products = Product::with('category')
            ->where('category_id', $category->id)
            ->where('status', 'Aktif')
            ->paginate(8);

        $categories = Category::has('products')->get();

        return view('user.products.index', compact(
            'products',
            'categories'
        ));
    }

    // Detail produk
    public function show($slug)
    {
        $product = Product::with(['category'])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('user.products.show', compact('product'));
    }
}