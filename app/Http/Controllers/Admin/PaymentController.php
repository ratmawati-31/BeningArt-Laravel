<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('order.user')->latest()->paginate(10);
        return view('admin.payments.index', compact('payments'));
    }

    public function show(Payment $payment)
    {
        $payment->load('order.user');
        return view('admin.payments.show', compact('payment'));
    }

    public function verify(Payment $payment)
    {
        $payment->update([
            'status' => 'Lunas' // Use 'Lunas' per user instruction
        ]);

        $payment->order->update([
            'status' => 'Diproses' // Order status becomes 'Diproses'
        ]);

        return redirect()->route('admin.payments.show', $payment->id)
            ->with('success', 'Pembayaran berhasil diverifikasi.');
    }

    public function reject(Payment $payment)
    {
        $payment->update([
            'status' => 'Ditolak'
        ]);

        $payment->order->update([
            'status' => 'Pending' // Use 'Pending' per user instruction (Menunggu Pembayaran)
        ]);

        return redirect()->route('admin.payments.show', $payment->id)
            ->with('success', 'Pembayaran berhasil ditolak.');
    }
}
