@extends('layouts.admin')

@section('title', 'Pesanan Custom')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-4xl font-bold text-slate-800">
                Pesanan Custom
            </h2>
            <p class="text-slate-500 mt-2">
                Kelola pesanan custom dari pelanggan.
            </p>
        </div>
    </div>

    {{-- Alert --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-300 text-green-700 px-5 py-4 rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    <!-- Table -->
    <div class="bg-white rounded-2xl shadow-sm hover:shadow-md transition-shadow duration-300 overflow-hidden border border-slate-200">
        <table class="w-full">
            <thead class="bg-slate-50">
                <tr class="text-left text-sm text-slate-500 uppercase tracking-wider">
                    <th class="p-6">ID</th>
                    <th>Pelanggan</th>
                    <th>Jenis Kaca</th>
                    <th>Status</th>
                    <th>Estimasi Harga</th>
                    <th>Tanggal</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($customOrders as $order)
                <tr class="border-t hover:bg-slate-50 transition">
                    <td class="p-6 font-semibold">
                        #{{ $order->id }}
                    </td>
                    <td>
                        <div>
                            <p class="font-semibold text-slate-800">
                                {{ $order->user->name }}
                            </p>
                            <p class="text-sm text-slate-500">
                                {{ $order->user->email }}
                            </p>
                        </div>
                    </td>
                    <td class="text-slate-600">
                        {{ $order->jenis_kaca }}
                    </td>
                    <td>
                        @if($order->status == 'Menunggu')
                            <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-sm font-medium">
                                Menunggu
                            </span>
                        @elseif($order->status == 'Diproses')
                            <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-sm font-medium">
                                Diproses
                            </span>
                        @elseif($order->status == 'Disetujui')
                            <span class="px-3 py-1 rounded-full bg-indigo-100 text-indigo-700 text-sm font-medium">
                                Disetujui
                            </span>
                        @elseif($order->status == 'Selesai')
                            <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-sm font-medium">
                                Selesai
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-sm font-medium">
                                Ditolak
                            </span>
                        @endif
                    </td>
                    <td class="font-semibold text-sky-600">
                        {{ $order->estimasi_harga ? 'Rp ' . number_format($order->estimasi_harga, 0, ',', '.') : 'Belum diestimasi' }}
                    </td>
                    <td class="text-slate-600">
                        {{ $order->created_at->format('d M Y') }}
                    </td>
                    <td>
                        <div class="flex justify-center gap-3">
                            <a href="{{ route('admin.custom-orders.show', $order->id) }}" class="p-2 rounded-lg bg-sky-100 text-sky-600 hover:bg-sky-500 hover:text-white transition shadow-sm hover:shadow">
                                <x-heroicon-o-eye class="w-5 h-5"/>
                            </a>
                            <form action="{{ route('admin.custom-orders.destroy', $order->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Hapus pesanan custom ini?')" class="p-2 rounded-lg bg-red-100 text-red-600 hover:bg-red-500 hover:text-white transition shadow-sm hover:shadow">
                                    <x-heroicon-o-trash class="w-5 h-5"/>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="py-16 text-center text-slate-400">
                        Belum ada pesanan custom.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
