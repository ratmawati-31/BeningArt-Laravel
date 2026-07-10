@extends('layouts.admin')

@section('title', 'Kelola Pembayaran')

@section('content')

<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-3xl font-bold text-slate-800">Data Pembayaran</h1>
        <p class="text-slate-500 mt-1">Daftar semua pembayaran pesanan pelanggan</p>
    </div>
</div>

@if (session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl relative mb-6" role="alert">
        <span class="block sm:inline">{{ session('success') }}</span>
    </div>
@endif

<div class="bg-white rounded-2xl shadow-sm hover:shadow-md transition-shadow duration-300 overflow-hidden border border-slate-200">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase text-xs tracking-wider">
                    <th class="px-6 py-4 font-semibold">No. Order</th>
                    <th class="px-6 py-4 font-semibold">Customer</th>
                    <th class="px-6 py-4 font-semibold">Total</th>
                    <th class="px-6 py-4 font-semibold">Metode</th>
                    <th class="px-6 py-4 font-semibold">Tanggal Upload</th>
                    <th class="px-6 py-4 font-semibold">Status</th>
                    <th class="px-6 py-4 font-semibold text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-700">
                @forelse ($payments as $payment)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 font-semibold text-slate-900">
                            {{ $payment->order->kode_order }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $payment->order->nama_penerima }}
                        </td>
                        <td class="px-6 py-4 font-semibold text-blue-600">
                            Rp {{ number_format($payment->nominal, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $payment->metode_pembayaran }}
                        </td>
                        <td class="px-6 py-4 text-sm">
                            {{ $payment->tanggal_pembayaran ? \Carbon\Carbon::parse($payment->tanggal_pembayaran)->format('d M Y H:i') : '-' }}
                        </td>
                        <td class="px-6 py-4">
                            @if ($payment->status === 'Belum Bayar')
                                <span class="bg-slate-100 text-slate-700 px-3 py-1 rounded-full text-xs font-bold">Belum Bayar</span>
                            @elseif ($payment->status === 'Menunggu Verifikasi')
                                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold">Menunggu Verifikasi</span>
                            @elseif ($payment->status === 'Lunas')
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">Diverifikasi</span>
                            @elseif ($payment->status === 'Ditolak')
                                <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold">Ditolak</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('admin.payments.show', $payment->id) }}" class="inline-block p-2 rounded-lg bg-sky-100 text-sky-600 hover:bg-sky-500 hover:text-white transition shadow-sm hover:shadow">
                                <x-heroicon-o-eye class="w-5 h-5"/>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-slate-500">
                            Belum ada data pembayaran.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($payments->hasPages())
        <div class="px-6 py-4 border-t border-slate-200">
            {{ $payments->links() }}
        </div>
    @endif
</div>

@endsection
