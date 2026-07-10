<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        if (count($cart) == 0) {

            return redirect()
                ->route('cart.index')
                ->with('error', 'Keranjang masih kosong.');

        }

        $total = 0;

        foreach ($cart as $item) {

            $total += $item['harga'] * $item['qty'];

        }

        return view('user.checkout.index', compact(
            'cart',
            'total'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([

            'nama_penerima' => 'required',

            'email' => 'required|email',

            'no_hp' => 'required',

            'alamat' => 'required',

            'kota' => 'required',

            'provinsi' => 'required',

            'kode_pos' => 'required',

            'metode_pembayaran' => 'required',

        ]);

        $cart = session()->get('cart', []);

        if (count($cart) == 0) {

            return redirect()->route('cart.index');

        }

        $subtotal = 0;

        foreach ($cart as $item) {

            $subtotal += $item['harga'] * $item['qty'];

        }

        $ongkir = 0;

        // ===========================
        // Simpan Order
        // ===========================

        $order = Order::create([

            'kode_order' => 'INV-' . strtoupper(Str::random(8)),

            'user_id' => Auth::id(),

            'jenis_pesanan' => 'Produk',

            'nama_penerima' => $request->nama_penerima,

            'email' => $request->email,

            'no_hp' => $request->no_hp,

            'alamat' => $request->alamat,

            'kota' => $request->kota,

            'provinsi' => $request->provinsi,

            'kode_pos' => $request->kode_pos,

            'metode_pembayaran' => $request->metode_pembayaran,

            'subtotal' => $subtotal,

            'ongkir' => $ongkir,

            'total_harga' => $subtotal,

            'status' => 'Pending',

            'catatan' => $request->catatan,

        ]);

        // ===========================
        // Simpan Detail Pesanan
        // ===========================

        foreach ($cart as $item) {

            OrderDetail::create([

                'order_id' => $order->id,

                'product_id' => $item['id'],

                'jumlah' => $item['qty'],

                'harga' => $item['harga'],

                'subtotal' => $item['qty'] * $item['harga'],

            ]);

        }

        // ===========================
        // Simpan Data Pembayaran (Jika Transfer Bank)
        // ===========================

        if ($request->metode_pembayaran === 'Transfer Bank') {
            Payment::create([
                'order_id' => $order->id,
                'metode_pembayaran' => $request->metode_pembayaran,
                'nominal' => $order->total_harga,
                'status' => 'Belum Bayar',
            ]);
        }

        // ===========================
        // Hapus Keranjang
        // ===========================

        session()->forget('cart');

        return redirect()
            ->route('home')
            ->with('success', 'Pesanan berhasil dibuat.');
    }
}