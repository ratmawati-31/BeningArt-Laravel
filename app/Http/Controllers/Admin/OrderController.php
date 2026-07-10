<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\User;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $orders = Order::latest()->paginate(10);

    return view('admin.orders.index', compact('orders'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
{
    $users = User::orderBy('name')->get();

    return view('admin.orders.create', compact('users'));
}
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
{
    $order->load('details.product');

    return view('admin.orders.show', compact('order'));
}

    public function updateStatus(Request $request, Order $order)
{
    $request->validate([
        'status' => 'required'
    ]);

    $order->update([
        'status' => $request->status
    ]);

    return back()->with(
        'success',
        'Status pesanan berhasil diperbarui.'
    );
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
    OrderDetail::where('order_id', $order->id)->delete();

    $order->delete();

    return redirect()
        ->route('admin.orders.index')
        ->with('success', 'Pesanan berhasil dihapus.');
    }
}
