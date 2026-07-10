<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    public function create(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $payment = $order->payment;

        if (!$payment) {
            abort(404, 'Data pembayaran tidak ditemukan.');
        }

        // Only allow upload if status is Belum Bayar or Ditolak
        if ($payment->status !== 'Belum Bayar' && $payment->status !== 'Ditolak') {
            return redirect()->route('user.orders.show', $order->id)
                ->with('error', 'Pembayaran sedang diproses atau sudah lunas.');
        }

        return view('user.payments.create', compact('order', 'payment'));
    }

    public function store(Request $request, Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $payment = $order->payment;

        if (!$payment) {
            abort(404, 'Data pembayaran tidak ditemukan.');
        }

        $request->validate([
            'nama_pengirim' => 'required|string|max:255',
            'bank_pengirim' => 'required|string|max:255',
            'bukti_transfer' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $path = $request->file('bukti_transfer')->store('payments', 'public');

        $payment->update([
            'nama_pengirim' => $request->nama_pengirim,
            'bank_pengirim' => $request->bank_pengirim,
            'bukti_transfer' => $path,
            'tanggal_pembayaran' => now(),
            'status' => 'Menunggu Verifikasi',
        ]);

        return redirect()->route('user.orders.show', $order->id)
            ->with('success', 'Bukti pembayaran berhasil diupload dan menunggu verifikasi.');
    }
}
