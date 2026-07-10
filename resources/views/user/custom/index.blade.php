@extends('user.layouts.app')

@section('title', 'Pesanan Custom Saya')

@section('content')

<section class="bg-slate-50 py-16">
    <div class="max-w-7xl mx-auto px-6">
        
        <div class="mb-10 flex items-center justify-between">
            <div>
                <h1 class="text-4xl font-bold">
                    Pesanan Custom Saya
                </h1>
                <p class="text-slate-500 mt-2">
                    Lihat status dan estimasi harga untuk pesanan custom Anda.
                </p>
            </div>
            <a href="{{ route('custom.create') }}" class="bg-[#0B3A75] text-white px-6 py-3 rounded-xl hover:bg-blue-800 transition">
                + Buat Pesanan Custom
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-300 text-green-700 px-5 py-4 rounded-xl mb-6">
                {{ session('success') }}
            </div>
        @endif

        @forelse($customOrders as $order)
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-6 mb-6 hover:shadow-lg transition">
            <div class="flex justify-between items-start">
                <div>
                    <h2 class="text-xl font-bold">
                        Pesanan Custom #{{ $order->id }}
                    </h2>
                    <p class="text-slate-500 mt-1">
                        {{ $order->created_at->format('d F Y H:i') }}
                    </p>
                </div>
                <div>
                    @if($order->status == 'Menunggu')
                        <span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full text-sm font-semibold">
                            Menunggu Estimasi
                        </span>
                    @elseif($order->status == 'Diproses')
                        <span class="bg-blue-100 text-blue-700 px-4 py-2 rounded-full text-sm font-semibold">
                            Menunggu Persetujuan Anda
                        </span>
                    @elseif($order->status == 'Disetujui')
                        <span class="bg-indigo-100 text-indigo-700 px-4 py-2 rounded-full text-sm font-semibold">
                            Disetujui & Dikerjakan
                        </span>
                    @elseif($order->status == 'Selesai')
                        <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-semibold">
                            Selesai
                        </span>
                    @else
                        <span class="bg-red-100 text-red-700 px-4 py-2 rounded-full text-sm font-semibold">
                            Ditolak
                        </span>
                    @endif
                </div>
            </div>

            <hr class="my-5 border-slate-200">

            <div class="flex justify-between items-center">
                <div>
                    <p class="text-slate-500">
                        Estimasi Harga
                    </p>
                    <h3 class="text-3xl font-bold {{ $order->estimasi_harga ? 'text-[#0B3A75]' : 'text-slate-400' }}">
                        {{ $order->estimasi_harga ? 'Rp ' . number_format($order->estimasi_harga, 0, ',', '.') : 'Belum Tersedia' }}
                    </h3>
                </div>
                <a href="{{ route('custom.show', $order->id) }}" class="border border-slate-200 text-slate-700 px-6 py-3 rounded-xl hover:bg-slate-50 transition font-medium">
                    Lihat Detail
                </a>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-3xl shadow p-20 text-center">
            <h2 class="text-3xl font-bold">
                Belum ada pesanan custom
            </h2>
            <p class="text-slate-500 mt-3">
                Anda belum pernah membuat permintaan pesanan custom.
            </p>
            <a href="{{ route('custom.create') }}" class="inline-block mt-6 bg-[#0B3A75] text-white px-6 py-3 rounded-xl hover:bg-blue-800 transition">
                Buat Pesanan Custom
            </a>
        </div>
        @endforelse

    </div>
</section>

@endsection
