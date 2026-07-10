@extends('user.layouts.app')

@section('title', 'Upload Bukti Pembayaran')

@section('content')

<section class="bg-slate-50 py-16 min-h-screen">
    <div class="max-w-3xl mx-auto px-6">
        
        <div class="flex justify-between items-center mb-10">
            <div>
                <h1 class="text-3xl font-bold">Upload Bukti Pembayaran</h1>
                <p class="text-slate-500 mt-2">Pesanan {{ $order->kode_order }}</p>
            </div>
            <a href="{{ route('user.orders.show', $order->id) }}" class="border px-5 py-3 rounded-xl hover:bg-slate-100">
                ← Batal
            </a>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 text-red-600 p-4 rounded-xl mb-6">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-3xl shadow-sm p-8">
            <div class="bg-sky-50 text-sky-800 p-6 rounded-2xl mb-8">
                <h3 class="font-bold mb-2">Informasi Pembayaran</h3>
                <p class="text-sm">Silakan transfer sesuai dengan total pembayaran ke rekening berikut:</p>
                <div class="mt-4">
                    <p class="text-sm text-sky-700">Total Pembayaran</p>
                    <p class="text-2xl font-bold text-blue-700">Rp {{ number_format($payment->nominal, 0, ',', '.') }}</p>
                </div>
                <div class="mt-4 grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-sky-700">Bank Tujuan</p>
                        <p class="font-bold">BCA</p>
                    </div>
                    <div>
                        <p class="text-sm text-sky-700">Nomor Rekening</p>
                        <p class="font-bold">1234567890</p>
                    </div>
                    <div class="col-span-2">
                        <p class="text-sm text-sky-700">Atas Nama</p>
                        <p class="font-bold">Bening Art Official</p>
                    </div>
                </div>
            </div>

            <form action="{{ route('user.payments.store', $order->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-6">
                    <label class="block text-slate-700 font-semibold mb-2">Nama Pengirim (Sesuai Rekening)</label>
                    <input type="text" name="nama_pengirim" class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>

                <div class="mb-6">
                    <label class="block text-slate-700 font-semibold mb-2">Bank Pengirim</label>
                    <input type="text" name="bank_pengirim" class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>

                <div class="mb-8">
                    <label class="block text-slate-700 font-semibold mb-2">Upload Bukti Transfer</label>
                    <p class="text-xs text-slate-500 mb-2">Format: JPG, JPEG, PNG. Maksimal 2MB.</p>
                    <input type="file" name="bukti_transfer" accept="image/jpeg,image/png,image/jpg" class="w-full border rounded-xl px-4 py-3" required>
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg transition">
                    Upload Bukti Pembayaran
                </button>
            </form>
        </div>

    </div>
</section>

@endsection
