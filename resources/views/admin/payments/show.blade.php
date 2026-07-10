@extends('layouts.admin')

@section('title', 'Detail Pembayaran')

@section('content')

<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-3xl font-bold text-slate-800">Detail Pembayaran</h1>
        <p class="text-slate-500 mt-1">Review bukti transfer dari pelanggan</p>
    </div>
    <a href="{{ route('admin.payments.index') }}" class="bg-white border border-slate-200 text-slate-700 px-5 py-2 rounded-xl hover:bg-slate-50 transition shadow-sm font-semibold">
        ← Kembali
    </a>
</div>

@if (session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl relative mb-6" role="alert">
        <span class="block sm:inline">{{ session('success') }}</span>
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2 space-y-8">
        
        <!-- Informasi Order & Customer -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8">
            <h2 class="text-xl font-bold text-slate-800 mb-6 border-b pb-4">Informasi Customer & Pesanan</h2>
            
            <div class="grid grid-cols-2 gap-6">
                <div>
                    <p class="text-sm text-slate-500">Nomor Order</p>
                    <p class="font-bold text-lg text-slate-900">{{ $payment->order->kode_order }}</p>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Status Pesanan</p>
                    <p class="font-bold text-lg text-blue-600">{{ $payment->order->status }}</p>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Nama Customer</p>
                    <p class="font-bold text-slate-900">{{ $payment->order->nama_penerima }}</p>
                </div>
                <div>
                    <p class="text-sm text-slate-500">No. HP / Email</p>
                    <p class="font-bold text-slate-900">{{ $payment->order->no_hp }} / {{ $payment->order->email }}</p>
                </div>
            </div>
        </div>

        <!-- Informasi Pembayaran -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8">
            <h2 class="text-xl font-bold text-slate-800 mb-6 border-b pb-4">Informasi Pembayaran</h2>
            
            <div class="grid grid-cols-2 gap-6 mb-8">
                <div>
                    <p class="text-sm text-slate-500">Status Pembayaran</p>
                    @if ($payment->status === 'Belum Bayar')
                        <span class="inline-block mt-1 bg-slate-100 text-slate-700 px-3 py-1 rounded-full text-sm font-bold">Belum Bayar</span>
                    @elseif ($payment->status === 'Menunggu Verifikasi')
                        <span class="inline-block mt-1 bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm font-bold">Menunggu Verifikasi</span>
                    @elseif ($payment->status === 'Lunas')
                        <span class="inline-block mt-1 bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-bold">Diverifikasi (Lunas)</span>
                    @elseif ($payment->status === 'Ditolak')
                        <span class="inline-block mt-1 bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-bold">Ditolak</span>
                    @endif
                </div>
                <div>
                    <p class="text-sm text-slate-500">Total Tagihan</p>
                    <p class="font-bold text-2xl text-blue-600">Rp {{ number_format($payment->nominal, 0, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Nama Pengirim</p>
                    <p class="font-bold text-slate-900">{{ $payment->nama_pengirim ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Bank Pengirim</p>
                    <p class="font-bold text-slate-900">{{ $payment->bank_pengirim ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Tanggal Upload</p>
                    <p class="font-bold text-slate-900">{{ $payment->tanggal_pembayaran ? \Carbon\Carbon::parse($payment->tanggal_pembayaran)->format('d M Y H:i') : '-' }}</p>
                </div>
            </div>

            @if ($payment->status === 'Menunggu Verifikasi')
                <div class="flex gap-4 pt-6 border-t">
                    <form action="{{ route('admin.payments.verify', $payment->id) }}" method="POST" class="flex-1">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 rounded-xl transition shadow-md" onclick="return confirm('Yakin ingin memverifikasi pembayaran ini?')">
                            ✅ Verifikasi Pembayaran
                        </button>
                    </form>
                    <form action="{{ route('admin.payments.reject', $payment->id) }}" method="POST" class="flex-1">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="w-full bg-red-500 hover:bg-red-600 text-white font-bold py-3 rounded-xl transition shadow-md" onclick="return confirm('Yakin ingin menolak pembayaran ini?')">
                            ❌ Tolak Pembayaran
                        </button>
                    </form>
                </div>
            @endif
        </div>

    </div>

    <!-- Preview Bukti -->
    <div>
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8 sticky top-8">
            <h2 class="text-xl font-bold text-slate-800 mb-6 border-b pb-4">Bukti Transfer</h2>
            
            @if ($payment->bukti_transfer)
                <img src="{{ asset('storage/' . $payment->bukti_transfer) }}" alt="Bukti Transfer" class="w-full rounded-xl border border-slate-200 mb-6 object-cover shadow-sm">
                
                <a href="{{ asset('storage/' . $payment->bukti_transfer) }}" download class="w-full block text-center bg-slate-100 hover:bg-slate-200 text-slate-800 font-semibold py-3 rounded-xl transition">
                    ⬇️ Download Bukti Transfer
                </a>
            @else
                <div class="bg-slate-50 p-8 rounded-xl text-center border-2 border-dashed border-slate-200">
                    <p class="text-slate-500">Belum ada bukti transfer yang diupload.</p>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection
