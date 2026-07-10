<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    /**
     * Menampilkan daftar wishlist user.
     */
    public function index()
    {
        $wishlists = Wishlist::with('product')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('user.wishlist.index', compact('wishlists'));
    }

    /**
     * Menambahkan produk ke wishlist.
     */
    public function store(Request $request, Product $product)
    {
        $exists = Wishlist::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Produk sudah ada di wishlist Anda.');
        }

        Wishlist::create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
        ]);

        return back()->with('success', 'Produk berhasil ditambahkan ke wishlist.');
    }

    /**
     * Menghapus produk dari wishlist.
     */
    public function destroy(Wishlist $wishlist)
    {
        // Pastikan hanya pemilik yang bisa menghapus
        if ($wishlist->user_id !== Auth::id()) {
            abort(403);
        }

        $wishlist->delete();

        return back()->with('success', 'Produk berhasil dihapus dari wishlist.');
    }
}
