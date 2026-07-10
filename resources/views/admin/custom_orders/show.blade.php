@extends('layouts.admin')

@section('title', 'Detail Pesanan Custom')

@section('content')
<div class="space-y-8">

    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-4xl font-bold text-slate-800">
                Detail Pesanan Custom
            </h2>
            <p class="text-slate-500 mt-2">
                Informasi detail pesanan custom pelanggan.
            </p>
        </div>
        <a href="{{ route('admin.custom-orders.index') }}" class="px-5 py-3 rounded-xl border hover:bg-slate-100 transition">
            &larr; Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-300 text-green-700 px-5 py-4 rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    {{-- Informasi Status & Estimasi Harga --}}
    <div class="grid md:grid-cols-2 gap-8">
        
        <div class="bg-white rounded-3xl shadow-sm p-8">
            <h3 class="text-2xl font-bold mb-6 text-slate-800">
                Status Pesanan
            </h3>
            
            <form action="{{ route('admin.custom-orders.updateStatus', $customOrder->id) }}" method="POST">
                @csrf
                @method('PATCH')
                
                <div class="flex gap-3">
                    <select name="status" class="flex-1 border rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-700 outline-none">
                        <option value="Menunggu" {{ $customOrder->status == 'Menunggu' ? 'selected' : '' }}>🟡 Menunggu</option>
                        <option value="Diproses" {{ $customOrder->status == 'Diproses' ? 'selected' : '' }}>🔵 Diproses</option>
                        <option value="Disetujui" {{ $customOrder->status == 'Disetujui' ? 'selected' : '' }}>🟣 Disetujui</option>
                        <option value="Selesai" {{ $customOrder->status == 'Selesai' ? 'selected' : '' }}>✅ Selesai</option>
                        <option value="Ditolak" {{ $customOrder->status == 'Ditolak' ? 'selected' : '' }}>❌ Ditolak</option>
                    </select>
                    
                    <button class="bg-[#0B3A75] text-white px-6 py-3 rounded-xl hover:bg-blue-800 transition font-medium">
                        Update Status
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-3xl shadow-sm p-8">
            <h3 class="text-2xl font-bold mb-6 text-slate-800">
                Estimasi Harga
            </h3>
            
            <form action="{{ route('admin.custom-orders.updateEstimate', $customOrder->id) }}" method="POST">
                @csrf
                @method('PATCH')
                
                <div class="flex gap-3">
                    <input type="number" name="estimasi_harga" value="{{ $customOrder->estimasi_harga }}" placeholder="Masukkan estimasi harga..." class="flex-1 border rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-700 outline-none" required>
                    
                    <button class="bg-[#0B3A75] text-white px-6 py-3 rounded-xl hover:bg-blue-800 transition font-medium">
                        Simpan Harga
                    </button>
                </div>
                @error('estimasi_harga')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </form>
            <p class="text-sm text-slate-500 mt-3">
                *Memberikan estimasi harga akan otomatis mengubah status menjadi "Diproses".
            </p>
        </div>

    </div>

    {{-- Detail Pelanggan & Pesanan --}}
    <div class="grid md:grid-cols-2 gap-8">
        
        <div class="bg-white rounded-3xl shadow-sm p-8">
            <h3 class="text-2xl font-bold mb-6 text-slate-800">
                Data Pelanggan
            </h3>
            <div class="space-y-4">
                <div>
                    <p class="text-slate-500 text-sm">Nama Lengkap</p>
                    <h4 class="font-semibold text-lg">{{ $customOrder->user->name }}</h4>
                </div>
                <div>
                    <p class="text-slate-500 text-sm">Email</p>
                    <h4 class="font-semibold text-lg">{{ $customOrder->user->email }}</h4>
                </div>
                <div>
                    <p class="text-slate-500 text-sm">Tanggal Pemesanan</p>
                    <h4 class="font-semibold text-lg">{{ $customOrder->created_at->format('d F Y H:i') }}</h4>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-sm p-8">
            <h3 class="text-2xl font-bold mb-6 text-slate-800">
                Spesifikasi Pesanan
            </h3>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-slate-500 text-sm">Jenis Kaca</p>
                    <h4 class="font-semibold text-lg">{{ $customOrder->jenis_kaca ?? '-' }}</h4>
                </div>
                <div>
                    <p class="text-slate-500 text-sm">Ketebalan Kaca</p>
                    <h4 class="font-semibold text-lg">{{ $customOrder->ketebalan ? $customOrder->ketebalan . ' mm' : '-' }}</h4>
                </div>
                <div>
                    <p class="text-slate-500 text-sm">Dimensi (P x L)</p>
                    <h4 class="font-semibold text-lg">{{ $customOrder->panjang ?? 0 }} cm x {{ $customOrder->lebar ?? 0 }} cm</h4>
                </div>
                <div>
                    <p class="text-slate-500 text-sm">Jenis Aluminium</p>
                    <h4 class="font-semibold text-lg">{{ $customOrder->jenis_aluminium ?? '-' }}</h4>
                </div>
                <div>
                    <p class="text-slate-500 text-sm">Warna</p>
                    <h4 class="font-semibold text-lg">{{ $customOrder->warna ?? '-' }}</h4>
                </div>
            </div>
        </div>

    </div>

    {{-- Catatan & Desain --}}
    <div class="grid md:grid-cols-2 gap-8">
        
        <div class="bg-white rounded-3xl shadow-sm p-8">
            <h3 class="text-2xl font-bold mb-6 text-slate-800">
                Catatan Pelanggan
            </h3>
            <div class="bg-slate-50 rounded-xl p-5 border border-slate-100 min-h-[150px]">
                @if($customOrder->catatan)
                    <p class="text-slate-700 whitespace-pre-line">{{ $customOrder->catatan }}</p>
                @else
                    <p class="text-slate-400 italic">Tidak ada catatan.</p>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-sm p-8">
            <h3 class="text-2xl font-bold mb-6 text-slate-800">
                Gambar Desain
            </h3>
            <div class="rounded-xl overflow-hidden border border-slate-100 flex items-center justify-center min-h-[200px] bg-slate-50">
                @if($customOrder->gambar_desain)
                    <img src="{{ asset('storage/' . $customOrder->gambar_desain) }}" alt="Desain Custom" class="max-w-full h-auto object-contain">
                @else
                    <p class="text-slate-400 italic">Tidak ada gambar desain.</p>
                @endif
            </div>
        </div>

    </div>

</div>
@endsection
