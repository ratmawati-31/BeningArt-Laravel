@extends('user.layouts.app')

@section('title','Detail Pesanan')

@section('content')

<section class="bg-slate-50 py-16">

<div class="max-w-6xl mx-auto px-6">

    <!-- Header -->
    <div class="flex justify-between items-center mb-10">

        <div>
            <h1 class="text-4xl font-bold">
                Detail Pesanan
            </h1>

            <p class="text-slate-500 mt-2">
                {{ $order->kode_order }}
            </p>

        </div>

        <a href="{{ route('user.orders') }}"
           class="border px-5 py-3 rounded-xl hover:bg-slate-100">

            ← Kembali

        </a>

    </div>

    <!-- Status -->
    <div class="bg-white rounded-3xl shadow-sm p-6 mb-8">

        <div class="flex justify-between items-center">

            <div>

                <p class="text-slate-500">
                    Status Pesanan
                </p>

                <h2 class="text-3xl font-bold mt-2">
                    {{ $order->status }}
                </h2>

            </div>

            <div>

                @if($order->status=="Pending")

                    <span class="bg-yellow-100 text-yellow-700 px-5 py-2 rounded-full">
                        🟡 Menunggu Pembayaran
                    </span>

                @elseif($order->status=="Diproses")

                    <span class="bg-blue-100 text-blue-700 px-5 py-2 rounded-full">
                        🔵 Diproses
                    </span>

                @elseif($order->status=="Dikirim")

                    <span class="bg-purple-100 text-purple-700 px-5 py-2 rounded-full">
                        🚚 Dikirim
                    </span>

                @elseif($order->status=="Selesai")

                    <span class="bg-green-100 text-green-700 px-5 py-2 rounded-full">
                        ✅ Selesai
                    </span>

                @endif

            </div>

        </div>

    </div>

    <!-- Data Penerima -->

    <div class="bg-white rounded-3xl shadow-sm p-8 mb-8">

        <h2 class="text-2xl font-bold mb-6">
            Data Penerima
        </h2>

        <div class="grid md:grid-cols-2 gap-6">

            <div>

                <p class="text-slate-500">Nama</p>

                <strong>{{ $order->nama_penerima }}</strong>

            </div>

            <div>

                <p class="text-slate-500">Email</p>

                <strong>{{ $order->email }}</strong>

            </div>

            <div>

                <p class="text-slate-500">Nomor HP</p>

                <strong>{{ $order->no_hp }}</strong>

            </div>

            <div>

                <p class="text-slate-500">Metode Pembayaran</p>

                <strong>{{ $order->metode_pembayaran }}</strong>

            </div>

        </div>

        <div class="mt-6">

            <p class="text-slate-500">
                Alamat
            </p>

            <strong>

                {{ $order->alamat }},
                {{ $order->kota }},
                {{ $order->provinsi }},
                {{ $order->kode_pos }}

            </strong>

        </div>

    </div>

    <!-- Produk -->

    <div class="bg-white rounded-3xl shadow-sm p-8 mb-8">

        <h2 class="text-2xl font-bold mb-6">
            Produk Dipesan
        </h2>

        @foreach($order->details as $detail)

        <div class="flex justify-between items-center border-b py-5">

            <div class="flex gap-5">

                <img
                    src="{{ asset('storage/'.$detail->product->gambar) }}"
                    class="w-24 h-24 rounded-xl object-cover">

                <div>

                    <h3 class="font-bold text-lg">
                        {{ $detail->product->nama_produk }}
                    </h3>

                    <p class="text-slate-500">
                        Qty : {{ $detail->jumlah }}
                    </p>

                    <p class="text-slate-500">
                        Harga :
                        Rp {{ number_format($detail->harga,0,',','.') }}
                    </p>

                </div>

            </div>

            <div class="text-right">

                <h3 class="text-blue-700 font-bold text-xl">

                    Rp {{ number_format($detail->subtotal,0,',','.') }}

                </h3>

            </div>

        </div>

        @endforeach

    </div>

    <!-- Ringkasan -->

    <div class="bg-white rounded-3xl shadow-sm p-8">

        <h2 class="text-2xl font-bold mb-6">
            Ringkasan Pembayaran
        </h2>

        <div class="flex justify-between py-3">

            <span>Subtotal</span>

            <strong>

                Rp {{ number_format($order->subtotal,0,',','.') }}

            </strong>

        </div>

        <div class="flex justify-between py-3">

            <span>Ongkir</span>

            <strong>

                Rp {{ number_format($order->ongkir,0,',','.') }}

            </strong>

        </div>

        <hr class="my-5">

        <div class="flex justify-between items-center">

            <h2 class="text-3xl font-bold">
                Total
            </h2>

            <h2 class="text-4xl font-bold text-blue-700">

                Rp {{ number_format($order->total_harga,0,',','.') }}

            </h2>

        </div>

        @if ($order->metode_pembayaran === 'Transfer Bank' && $order->payment)

            <div class="mt-8 border-t pt-8">

                <h3 class="text-xl font-bold mb-4">
                    Informasi Transfer Bank
                </h3>

                @if ($order->payment->status === 'Belum Bayar' || $order->payment->status === 'Ditolak')

                    <div class="bg-yellow-50 text-yellow-800 p-5 rounded-xl mb-4">

                        @if($order->payment->status === 'Ditolak')

                            <p class="font-bold text-red-600 mb-2">
                                ❌ Pembayaran Ditolak. Silakan upload ulang bukti transfer yang valid.
                            </p>

                        @else

                            <p class="font-bold mb-2">
                                Silakan lakukan pembayaran sebesar
                                Rp {{ number_format($order->payment->nominal,0,',','.') }}
                            </p>

                        @endif

                        <p class="text-sm">
                            Transfer ke Rekening BCA:
                            <strong>1234567890</strong>
                            a/n Bening Art Official
                        </p>

                    </div>

                    <a href="{{ route('user.payments.create',$order->id) }}"
                       class="inline-block bg-blue-600 text-white font-bold py-3 px-6 rounded-xl hover:bg-blue-700 transition">

                        Upload Bukti Pembayaran

                    </a>

                @else

                    <div class="grid md:grid-cols-2 gap-6">

                        <div>

                            <p class="text-slate-500">
                                Status Pembayaran
                            </p>

                            @if($order->payment->status=='Menunggu Verifikasi')

                                <span class="inline-block mt-2 bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full">

                                    ⏳ Menunggu Verifikasi

                                </span>

                            @elseif($order->payment->status=='Lunas')

                                <span class="inline-block mt-2 bg-green-100 text-green-700 px-4 py-2 rounded-full">

                                    ✅ Diverifikasi

                                </span>

                            @endif

                        </div>

                        <div>

                            <p class="text-slate-500">
                                Tanggal Upload
                            </p>

                            <strong>

                                {{ \Carbon\Carbon::parse($order->payment->tanggal_pembayaran)->format('d M Y H:i') }}

                            </strong>

                        </div>

                        <div>

                            <p class="text-slate-500">
                                Pengirim
                            </p>

                            <strong>

                                {{ $order->payment->nama_pengirim }}

                                ({{ $order->payment->bank_pengirim }})

                            </strong>

                        </div>

                        <div>

                            <p class="text-slate-500">
                                Bukti Transfer
                            </p>

                            <a href="{{ asset('storage/'.$order->payment->bukti_transfer) }}"
                               target="_blank"
                               class="text-blue-600 hover:underline">

                                Lihat Bukti Transfer

                            </a>

                        </div>

                    </div>

                @endif

            </div>

        @endif

    </div>

</div>

</section>

@endsection