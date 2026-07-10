<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::with('category')
            ->where('status', 'Aktif')
            ->latest()
            ->take(8)
            ->get();

        $categories = Category::has('products')->get();

        return view('user.home', compact(
            'products',
            'categories'
        ));
    }
}