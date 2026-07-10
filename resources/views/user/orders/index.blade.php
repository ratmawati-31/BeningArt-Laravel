@extends('user.layouts.app')

@section('title','Pesanan Saya')

@section('content')

<section class="bg-slate-50 py-16">

<div class="max-w-7xl mx-auto px-6">

    <div class="mb-10">

        <h1 class="text-4xl font-bold">

            Pesanan Saya

        </h1>

        <p class="text-slate-500 mt-2">

            Lihat riwayat pesanan Anda.

        </p>

    </div>

    @forelse($orders as $order)

    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-6 mb-6 hover:shadow-lg transition">

        <div class="flex justify-between items-start">

            <div>

                <h2 class="text-xl font-bold">

                    {{ $order->kode_order }}

                </h2>

                <p class="text-slate-500 mt-1">

                    {{ $order->created_at->format('d F Y H:i') }}

                </p>

            </div>

            <div>

                @if($order->status=='Pending')

                    <span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full text-sm font-semibold">

                        Pending

                    </span>

                @elseif($order->status=='Diproses')

                    <span class="bg-blue-100 text-blue-700 px-4 py-2 rounded-full text-sm font-semibold">

                        Diproses

                    </span>

                @elseif($order->status=='Dikirim')

                    <span class="bg-purple-100 text-purple-700 px-4 py-2 rounded-full text-sm font-semibold">

                        Dikirim

                    </span>

                @elseif($order->status=='Selesai')

                    <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-semibold">

                        Selesai

                    </span>

                @else

                    <span class="bg-red-100 text-red-700 px-4 py-2 rounded-full text-sm font-semibold">

                        Dibatalkan

                    </span>

                @endif

            </div>

        </div>

        <hr class="my-5">

        <div class="flex justify-between items-center">

            <div>

                <p class="text-slate-500">

                    Total Pembayaran

                </p>

                <h3 class="text-3xl font-bold text-blue-700">

                    Rp {{ number_format($order->total_harga,0,',','.') }}

                </h3>

            </div>

            <a
                href="{{ route('user.orders.show',$order) }}"
                class="bg-[#0B3A75] text-white px-6 py-3 rounded-xl hover:bg-blue-800 transition">

                Lihat Detail

            </a>

        </div>

    </div>

    @empty

    <div class="bg-white rounded-3xl shadow p-20 text-center">

        <h2 class="text-3xl font-bold">

            Belum ada pesanan

        </h2>

        <p class="text-slate-500 mt-3">

            Yuk mulai belanja produk Bening'Art.

        </p>

        <a
            href="{{ route('products.index') }}"
            class="inline-block mt-6 bg-[#0B3A75] text-white px-6 py-3 rounded-xl">

            Belanja Sekarang

        </a>

    </div>

    @endforelse

    <div class="mt-10">

        {{ $orders->links() }}

    </div>

</div>

</section>

@endsection