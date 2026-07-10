@extends('user.layouts.app')

@section('title', 'Detail Pesanan Custom')

@section('content')

<section class="bg-slate-50 py-16">
    <div class="max-w-4xl mx-auto px-6">
        
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-4xl font-bold">
                    Detail Pesanan Custom
                </h1>
                <p class="text-slate-500 mt-2">
                    #{{ $customOrder->id }} - Dibuat pada {{ $customOrder->created_at->format('d F Y') }}
                </p>
            </div>
            <a href="{{ route('custom.index') }}" class="px-5 py-3 rounded-xl border border-slate-300 hover:bg-slate-100 transition font-medium text-slate-700">
                &larr; Kembali
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-300 text-green-700 px-5 py-4 rounded-xl mb-6">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-300 text-red-700 px-5 py-4 rounded-xl mb-6">
                {{ session('error') }}
            </div>
        @endif

        {{-- Status and Action Card --}}
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8 mb-8">
            <div class="grid md:grid-cols-2 gap-8 items-center">
                <div>
                    <h3 class="text-lg font-bold text-slate-800 mb-2">Status Saat Ini</h3>
                    @if($customOrder->status == 'Menunggu')
                        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4">
                            <h4 class="font-bold text-yellow-700 mb-1">Menunggu Estimasi Harga</h4>
                            <p class="text-sm text-yellow-600">Admin kami sedang menghitung estimasi biaya untuk pesanan Anda. Mohon tunggu.</p>
                        </div>
                    @elseif($customOrder->status == 'Diproses')
                        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
                            <h4 class="font-bold text-blue-700 mb-1">Estimasi Telah Diberikan</h4>
                            <p class="text-sm text-blue-600">Silakan periksa estimasi harga di sebelah kanan dan berikan persetujuan Anda.</p>
                        </div>
                    @elseif($customOrder->status == 'Disetujui')
                        <div class="bg-indigo-50 border border-indigo-200 rounded-xl p-4">
                            <h4 class="font-bold text-indigo-700 mb-1">Pesanan Disetujui</h4>
                            <p class="text-sm text-indigo-600">Pesanan custom Anda sedang dalam proses pengerjaan oleh tim kami.</p>
                        </div>
                    @elseif($customOrder->status == 'Selesai')
                        <div class="bg-green-50 border border-green-200 rounded-xl p-4">
                            <h4 class="font-bold text-green-700 mb-1">Selesai</h4>
                            <p class="text-sm text-green-600">Pesanan custom Anda telah selesai dikerjakan.</p>
                        </div>
                    @else
                        <div class="bg-red-50 border border-red-200 rounded-xl p-4">
                            <h4 class="font-bold text-red-700 mb-1">Ditolak</h4>
                            <p class="text-sm text-red-600">Pesanan ini telah dibatalkan atau ditolak.</p>
                        </div>
                    @endif
                </div>

                <div class="bg-slate-50 rounded-2xl p-6 border border-slate-100">
                    <p class="text-slate-500 mb-1">Estimasi Harga</p>
                    <h2 class="text-4xl font-bold {{ $customOrder->estimasi_harga ? 'text-[#0B3A75]' : 'text-slate-400' }} mb-4">
                        {{ $customOrder->estimasi_harga ? 'Rp ' . number_format($customOrder->estimasi_harga, 0, ',', '.') : '-' }}
                    </h2>

                    @if($customOrder->status == 'Diproses')
                        <p class="text-sm text-slate-600 mb-4">Apakah Anda setuju dengan estimasi harga ini untuk melanjutkan pengerjaan?</p>
                        <form action="{{ route('custom.updateUserStatus', $customOrder->id) }}" method="POST" class="flex gap-3">
                            @csrf
                            @method('PATCH')
                            
                            <button type="submit" name="status" value="Ditolak" onclick="return confirm('Anda yakin ingin menolak estimasi ini? Pesanan akan dibatalkan.')" class="flex-1 py-3 border-2 border-red-500 text-red-600 font-bold rounded-xl hover:bg-red-50 transition">
                                Tolak
                            </button>
                            
                            <button type="submit" name="status" value="Disetujui" onclick="return confirm('Anda yakin menyetujui estimasi ini? Pesanan akan mulai dikerjakan.')" class="flex-1 py-3 bg-[#0B3A75] text-white font-bold rounded-xl hover:bg-blue-800 transition shadow-md shadow-blue-900/20">
                                Setujui
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        {{-- Detail Spesifikasi --}}
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8 mb-8">
            <h3 class="text-2xl font-bold mb-6 text-slate-800">Spesifikasi Pesanan</h3>
            
            <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                <div>
                    <p class="text-slate-500 text-sm mb-1">Jenis Kaca</p>
                    <p class="font-semibold text-lg">{{ $customOrder->jenis_kaca ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-slate-500 text-sm mb-1">Ketebalan Kaca</p>
                    <p class="font-semibold text-lg">{{ $customOrder->ketebalan ? $customOrder->ketebalan . ' mm' : '-' }}</p>
                </div>
                <div>
                    <p class="text-slate-500 text-sm mb-1">Dimensi</p>
                    <p class="font-semibold text-lg">{{ $customOrder->panjang ?? 0 }} x {{ $customOrder->lebar ?? 0 }} cm</p>
                </div>
                <div>
                    <p class="text-slate-500 text-sm mb-1">Jenis Aluminium</p>
                    <p class="font-semibold text-lg">{{ $customOrder->jenis_aluminium ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-slate-500 text-sm mb-1">Warna</p>
                    <p class="font-semibold text-lg">{{ $customOrder->warna ?? '-' }}</p>
                </div>
            </div>
        </div>

        {{-- Desain & Catatan --}}
        <div class="grid md:grid-cols-2 gap-8">
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8">
                <h3 class="text-2xl font-bold mb-6 text-slate-800">Catatan</h3>
                <div class="bg-slate-50 rounded-xl p-5 border border-slate-100 min-h-[150px]">
                    @if($customOrder->catatan)
                        <p class="text-slate-700 whitespace-pre-line">{{ $customOrder->catatan }}</p>
                    @else
                        <p class="text-slate-400 italic">Tidak ada catatan.</p>
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8">
                <h3 class="text-2xl font-bold mb-6 text-slate-800">Gambar Desain</h3>
                <div class="rounded-xl overflow-hidden border border-slate-100 flex items-center justify-center min-h-[150px] bg-slate-50">
                    @if($customOrder->gambar_desain)
                        <a href="{{ asset('storage/' . $customOrder->gambar_desain) }}" target="_blank">
                            <img src="{{ asset('storage/' . $customOrder->gambar_desain) }}" alt="Desain Custom" class="max-h-[250px] object-contain hover:scale-105 transition duration-300">
                        </a>
                    @else
                        <p class="text-slate-400 italic">Tidak ada gambar desain.</p>
                    @endif
                </div>
            </div>
        </div>

    </div>
</section>

@endsection
