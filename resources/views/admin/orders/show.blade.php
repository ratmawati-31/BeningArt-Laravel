@extends('layouts.admin')
@section('title','Detail Pesanan')

@section('content')

<div class="space-y-8">

    <div class="flex items-center justify-between">

        <div>

            <h2 class="text-4xl font-bold text-slate-800">

                Detail Pesanan

            </h2>

            <p class="text-slate-500 mt-2">

                Informasi lengkap pesanan pelanggan.

            </p>

        </div>

        <a
            href="{{ route('admin.orders.index') }}"
            class="px-5 py-3 rounded-xl border hover:bg-slate-100">

            ← Kembali

        </a>

    </div>

    {{-- Informasi Pesanan --}}

    <div class="bg-white rounded-3xl shadow-sm p-8">

        <h3 class="text-2xl font-bold mb-6">

            Informasi Pesanan

        </h3>

        <div class="grid md:grid-cols-2 gap-6">

            <div>

                <p class="text-slate-500">

                    Kode Order

                </p>

                <h4 class="font-bold text-lg">

                    {{ $order->kode_order }}

                </h4>

            </div>

            <div>

    <p class="text-slate-500 mb-3">

        Status Pesanan

    </p>

    <form action="{{ route('admin.orders.updateStatus',$order->id) }}"
          method="POST">

        @csrf
        @method('PATCH')

        <div class="flex gap-3">

            <select
                name="status"
                class="flex-1 border rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-700">

                <option value="Pending"
                    {{ $order->status=='Pending' ? 'selected' : '' }}>
                    🟡 Pending
                </option>

                <option value="Diproses"
                    {{ $order->status=='Diproses' ? 'selected' : '' }}>
                    🔵 Diproses
                </option>

                <option value="Dikirim"
                    {{ $order->status=='Dikirim' ? 'selected' : '' }}>
                    🚚 Dikirim
                </option>

                <option value="Selesai"
                    {{ $order->status=='Selesai' ? 'selected' : '' }}>
                    ✅ Selesai
                </option>

                <option value="Dibatalkan"
                    {{ $order->status=='Dibatalkan' ? 'selected' : '' }}>
                    ❌ Dibatalkan
                </option>

            </select>

            <button
                class="bg-[#0B3A75] text-white px-6 rounded-xl hover:bg-blue-800">

                Simpan

            </button>

        </div>

    </form>

</div>

            <div>

                <p class="text-slate-500">

                    Tanggal

                </p>

                <h4>

                    {{ $order->created_at->format('d F Y H:i') }}

                </h4>

            </div>

            <div>

                <p class="text-slate-500">

                    Metode Pembayaran

                </p>

                <h4>

                    {{ $order->metode_pembayaran }}

                </h4>

            </div>

        </div>

    </div>

    {{-- Data Pelanggan --}}

    <div class="bg-white rounded-3xl shadow-sm p-8">

        <h3 class="text-2xl font-bold mb-6">

            Data Pelanggan

        </h3>

        <div class="grid md:grid-cols-2 gap-6">

            <div>

                <p class="text-slate-500">

                    Nama

                </p>

                <h4 class="font-semibold">

                    {{ $order->nama_penerima }}

                </h4>

            </div>

            <div>

                <p class="text-slate-500">

                    Email

                </p>

                <h4>

                    {{ $order->email }}

                </h4>

            </div>

            <div>

                <p class="text-slate-500">

                    Nomor HP

                </p>

                <h4>

                    {{ $order->no_hp }}

                </h4>

            </div>

            <div>

                <p class="text-slate-500">

                    Kota

                </p>

                <h4>

                    {{ $order->kota }}

                </h4>

            </div>

        </div>

        <div class="mt-6">

            <p class="text-slate-500">

                Alamat Lengkap

            </p>

            <h4 class="leading-8">

                {{ $order->alamat }},
                {{ $order->provinsi }},
                {{ $order->kode_pos }}

            </h4>

        </div>

    </div>

    {{-- Produk --}}

    <div class="bg-white rounded-3xl shadow-sm p-8">

    <h3 class="text-2xl font-bold mb-6">

        Daftar Produk

    </h3>

    <div class="overflow-x-auto">

        <table class="w-full">

            <thead class="border-b">

                <tr class="text-left">

                    <th class="pb-4">Produk</th>

                    <th class="pb-4">Harga</th>

                    <th class="pb-4">Qty</th>

                    <th class="pb-4">Subtotal</th>

                </tr>

            </thead>

            <tbody>

                @foreach($order->details as $detail)

                <tr class="border-b">

                    <td class="py-5">

                        <div class="flex items-center gap-4">

                            <img
                                src="{{ asset('storage/'.$detail->product->gambar) }}"
                                class="w-20 h-20 rounded-xl object-cover">

                            <div>

                                <h4 class="font-semibold">

                                    {{ $detail->product->nama_produk }}

                                </h4>

                                <p class="text-sm text-slate-500">

                                    {{ $detail->product->jenis_kaca }}

                                </p>

                            </div>

                        </div>

                    </td>

                    <td>

                        Rp {{ number_format($detail->harga,0,',','.') }}

                    </td>

                    <td>

                        {{ $detail->jumlah }}

                    </td>

                    <td class="font-semibold text-sky-600">

                        Rp {{ number_format($detail->subtotal,0,',','.') }}

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

{{-- Ringkasan --}}

<div class="bg-white rounded-3xl shadow-sm p-8">

    <div class="flex justify-between py-3">

        <span>Subtotal</span>

        <strong>

            Rp {{ number_format($order->subtotal,0,',','.') }}

        </strong>

    </div>

    <div class="flex justify-between py-3">

        <span>Ongkos Kirim</span>

        <strong>

            Rp {{ number_format($order->ongkir,0,',','.') }}

        </strong>

    </div>

    <hr class="my-4">

    <div class="flex justify-between">

        <h3 class="text-2xl font-bold">

            Total

        </h3>

        <h3 class="text-3xl font-bold text-sky-600">

            Rp {{ number_format($order->total_harga,0,',','.') }}

        </h3>

    </div>

</div>

@endsection