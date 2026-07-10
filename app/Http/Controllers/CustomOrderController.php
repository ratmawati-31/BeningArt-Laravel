<?php

namespace App\Http\Controllers;

use App\Models\CustomOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomOrderController extends Controller
{
    public function index()
    {
        $customOrders = CustomOrder::where('user_id', auth()->id())->latest()->get();
        return view('user.custom.index', compact('customOrders'));
    }

    public function create()
    {
        return view('user.custom.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_kaca' => 'required',
            'panjang' => 'required|numeric',
            'lebar' => 'required|numeric',
            'ketebalan' => 'required',
            'warna' => 'nullable',
            'jenis_aluminium' => 'nullable',
            'gambar_desain' => 'nullable|image|max:2048',
            'catatan' => 'nullable'
        ]);

        $gambar = null;

        if ($request->hasFile('gambar_desain')) {
            $gambar = $request
                ->file('gambar_desain')
                ->store('custom-order', 'public');
        }

        DB::table('custom_orders')->insert([
            'user_id' => auth()->id(),
            'jenis_kaca' => $request->jenis_kaca,
            'panjang' => $request->panjang,
            'lebar' => $request->lebar,
            'ketebalan' => (float) str_replace(' mm', '', $request->ketebalan),
            'warna' => $request->warna,
            'jenis_aluminium' => $request->jenis_aluminium,
            'gambar_desain' => $gambar,
            'catatan' => $request->catatan,
            'status' => 'Menunggu',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('custom.index')
            ->with('success','Pesanan custom berhasil dikirim.');
    }

    public function show(CustomOrder $customOrder)
    {
        // Ensure user can only see their own custom order
        if ($customOrder->user_id !== auth()->id()) {
            abort(403);
        }

        return view('user.custom.show', compact('customOrder'));
    }

    public function updateUserStatus(Request $request, CustomOrder $customOrder)
    {
        if ($customOrder->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:Disetujui,Ditolak'
        ]);

        // User can only update status if it's currently 'Diproses'
        if ($customOrder->status !== 'Diproses') {
            return back()->with('error', 'Status pesanan tidak dapat diubah saat ini.');
        }

        $customOrder->update([
            'status' => $request->status
        ]);

        return redirect()->back()->with('success', 'Tanggapan Anda telah disimpan.');
    }
}