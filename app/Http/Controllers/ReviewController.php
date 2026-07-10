<?php

namespace App\Http\Controllers;

use App\Models\OrderDetail;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function create(OrderDetail $orderDetail)
    {
        if ($orderDetail->order->user_id != auth()->id() || $orderDetail->order->status != 'Selesai') {
            abort(403);
        }

        if ($orderDetail->review) {
            return redirect()->route('user.orders.show', $orderDetail->order_id)
                ->with('error', 'Produk ini sudah Anda ulas.');
        }

        return view('user.reviews.create', compact('orderDetail'));
    }

    public function store(Request $request, OrderDetail $orderDetail)
    {
        if ($orderDetail->order->user_id != auth()->id() || $orderDetail->order->status != 'Selesai') {
            abort(403);
        }

        if ($orderDetail->review) {
            return redirect()->route('user.orders.show', $orderDetail->order_id)
                ->with('error', 'Produk ini sudah Anda ulas.');
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('reviews', 'public');
        }

        Review::create([
            'user_id' => auth()->id(),
            'product_id' => $orderDetail->product_id,
            'order_detail_id' => $orderDetail->id,
            'rating' => $request->rating,
            'comment' => $request->comment,
            'image' => $imagePath,
        ]);

        return redirect()->route('user.orders.show', $orderDetail->order_id)
            ->with('success', 'Ulasan berhasil ditambahkan.');
    }
}
