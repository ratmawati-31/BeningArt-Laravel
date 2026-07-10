@extends('layouts.admin')

@section('title', 'Pesanan')

@section('content')

<div class="space-y-6 w-full">

    <!-- Header -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">

        <div>
            <h2 class="text-4xl font-bold text-slate-800">
                Manajemen Pesanan
            </h2>

            <p class="text-slate-500 mt-2">
                Kelola seluruh pesanan pelanggan Bening'Art.
            </p>
        </div>

        <div class="flex items-center gap-3">

            <input
                type="text"
                placeholder="Cari pesanan..."
                class="w-64 rounded-xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-sky-400 outline-none">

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

                <tr class="text-left">

                    <th class="p-6">Kode</th>

                    <th>Pelanggan</th>

                    <th>Total</th>

                    <th>Status</th>

                    <th>Tanggal</th>

                    <th class="text-center">Aksi</th>

                </tr>

            </thead>

            <tbody>

            @forelse($orders as $order)

                <tr class="border-t hover:bg-slate-50 transition">

                    <td class="p-6 font-semibold">

                        {{ $order->kode_order }}

                    </td>

                    <td>

                        <div>

                            <p class="font-semibold">

                                {{ $order->nama_penerima }}

                            </p>

                            <p class="text-sm text-slate-500">

                                {{ $order->email }}

                            </p>

                        </div>

                    </td>

                    <td class="font-semibold text-sky-600">

                        Rp {{ number_format($order->total_harga,0,',','.') }}

                    </td>

                    <td>

                        @if($order->status=='Pending')

                            <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-sm">
                                Pending
                            </span>

                        @elseif($order->status=='Diproses')

                            <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-sm">
                                Diproses
                            </span>

                        @elseif($order->status=='Dikirim')

                            <span class="px-3 py-1 rounded-full bg-cyan-100 text-cyan-700 text-sm">
                                Dikirim
                            </span>

                        @elseif($order->status=='Selesai')

                            <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-sm">
                                Selesai
                            </span>

                        @else

                            <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-sm">
                                Dibatalkan
                            </span>

                        @endif

                    </td>

                    <td>

                        {{ $order->created_at->format('d M Y') }}

                    </td>

                    <td>

                        <div class="flex justify-center gap-3">

                            <a
                                href="{{ route('admin.orders.show',$order->id) }}"
                                class="p-2 rounded-lg bg-sky-100 text-sky-600 hover:bg-sky-500 hover:text-white transition shadow-sm hover:shadow">
                                <x-heroicon-o-eye class="w-5 h-5"/>
                            </a>

                            <form
                                action="{{ route('admin.orders.destroy',$order->id) }}"
                                method="POST">

                                @csrf
                                @method('DELETE')

                                <button
                                    onclick="return confirm('Hapus pesanan ini?')"
                                    class="p-2 rounded-lg bg-red-100 text-red-600 hover:bg-red-500 hover:text-white transition shadow-sm hover:shadow">
                                    <x-heroicon-o-trash class="w-5 h-5"/>
                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="6" class="py-16 text-center text-slate-400">

                        Belum ada data pesanan.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

    <div>

        {{ $orders->links() }}

    </div>

</div>

@endsection