<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CustomOrder;

class CustomOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $customOrders = CustomOrder::with('user')->latest()->get();
        return view('admin.custom_orders.index', compact('customOrders'));
    }

    /**
     * Display the specified resource.
     */
    public function show(CustomOrder $customOrder)
    {
        $customOrder->load('user');
        return view('admin.custom_orders.show', compact('customOrder'));
    }

    /**
     * Update the status of the specified resource.
     */
    public function updateStatus(Request $request, CustomOrder $customOrder)
    {
        $request->validate([
            'status' => 'required|in:Menunggu,Diproses,Disetujui,Ditolak,Selesai'
        ]);

        $customOrder->update([
            'status' => $request->status
        ]);

        return redirect()->back()->with('success', 'Status pesanan custom berhasil diperbarui.');
    }

    /**
     * Update the estimated price of the specified resource.
     */
    public function updateEstimate(Request $request, CustomOrder $customOrder)
    {
        $request->validate([
            'estimasi_harga' => 'required|numeric|min:0'
        ]);

        $customOrder->estimasi_harga = $request->estimasi_harga;
        $customOrder->status = 'Diproses';
        $customOrder->save();

        return redirect()->back()->with('success', 'Estimasi harga berhasil diberikan.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CustomOrder $customOrder)
    {
        $customOrder->delete();
        return redirect()->route('admin.custom-orders.index')->with('success', 'Pesanan custom berhasil dihapus.');
    }
}
