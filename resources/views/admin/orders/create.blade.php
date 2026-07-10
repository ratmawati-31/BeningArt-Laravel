@extends('layouts.app')

@section('title', 'Tambah Pesanan')

@section('content')

<div class="max-w-6xl mx-auto">

    <div class="bg-white rounded-3xl shadow-sm p-8">

        <div class="mb-8">

            <h2 class="text-3xl font-bold text-slate-800">
                Tambah Pesanan
            </h2>

            <p class="text-slate-500 mt-2">
                Tambahkan data pesanan pelanggan.
            </p>

        </div>

        <form action="{{ route('admin.orders.store') }}" method="POST">

            @csrf

            <div class="grid grid-cols-2 gap-6">

                {{-- User --}}
                <div>

                    <label class="font-semibold text-slate-700">
                        Pelanggan
                    </label>

                    <select
                        name="user_id"
                        class="w-full mt-2 rounded-xl border-slate-300">

                        @foreach($users as $user)

                            <option value="{{ $user->id }}">

                                {{ $user->name }}

                            </option>

                        @endforeach

                    </select>

                </div>

                {{-- Jenis Pesanan --}}
                <div>

                    <label class="font-semibold">
                        Jenis Pesanan
                    </label>

                    <select
                        name="jenis_pesanan"
                        class="w-full mt-2 rounded-xl border-slate-300">

                        <option>Produk</option>

                        <option>Custom</option>

                    </select>

                </div>

                {{-- Nama --}}
                <div>

                    <label class="font-semibold">
                        Nama Penerima
                    </label>

                    <input
                        type="text"
                        name="nama_penerima"
                        class="w-full mt-2 rounded-xl border-slate-300">

                </div>

                {{-- Email --}}
                <div>

                    <label class="font-semibold">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        class="w-full mt-2 rounded-xl border-slate-300">

                </div>

                {{-- Nomor HP --}}
                <div>

                    <label class="font-semibold">
                        Nomor HP
                    </label>

                    <input
                        type="text"
                        name="no_hp"
                        class="w-full mt-2 rounded-xl border-slate-300">

                </div>

                {{-- Kota --}}
                <div>

                    <label class="font-semibold">
                        Kota
                    </label>

                    <input
                        type="text"
                        name="kota"
                        class="w-full mt-2 rounded-xl border-slate-300">

                </div>

                {{-- Provinsi --}}
                <div>

                    <label class="font-semibold">
                        Provinsi
                    </label>

                    <input
                        type="text"
                        name="provinsi"
                        class="w-full mt-2 rounded-xl border-slate-300">

                </div>

                {{-- Kode Pos --}}
                <div>

                    <label class="font-semibold">
                        Kode Pos
                    </label>

                    <input
                        type="text"
                        name="kode_pos"
                        class="w-full mt-2 rounded-xl border-slate-300">

                </div>

            </div>

            {{-- Alamat --}}

            <div class="mt-6">

                <label class="font-semibold">
                    Alamat
                </label>

                <textarea
                    name="alamat"
                    rows="4"
                    class="w-full mt-2 rounded-xl border-slate-300"></textarea>

            </div>

            <div class="grid grid-cols-3 gap-6 mt-6">

                {{-- Pembayaran --}}
                <div>

                    <label class="font-semibold">
                        Metode Pembayaran
                    </label>

                    <select
                        name="metode_pembayaran"
                        class="w-full mt-2 rounded-xl border-slate-300">

                        <option>Transfer Bank</option>

                        <option>QRIS</option>

                        <option>COD</option>

                    </select>

                </div>

                {{-- Subtotal --}}
                <div>

                    <label class="font-semibold">
                        Subtotal
                    </label>

                    <input
                        type="number"
                        name="subtotal"
                        class="w-full mt-2 rounded-xl border-slate-300">

                </div>

                {{-- Ongkir --}}
                <div>

                    <label class="font-semibold">
                        Ongkir
                    </label>

                    <input
                        type="number"
                        name="ongkir"
                        value="0"
                        class="w-full mt-2 rounded-xl border-slate-300">

                </div>

            </div>

            {{-- Total --}}

            <div class="mt-6">

                <label class="font-semibold">
                    Total Harga
                </label>

                <input
                    type="number"
                    name="total_harga"
                    class="w-full mt-2 rounded-xl border-slate-300">

            </div>

            {{-- Catatan --}}

            <div class="mt-6">

                <label class="font-semibold">
                    Catatan
                </label>

                <textarea
                    name="catatan"
                    rows="4"
                    class="w-full mt-2 rounded-xl border-slate-300"></textarea>

            </div>

            <div class="flex justify-end gap-4 mt-8">

                <a
                    href="{{ route('admin.orders.index') }}"
                    class="px-6 py-3 rounded-xl bg-slate-200 hover:bg-slate-300">

                    Batal

                </a>

                <button
                    class="px-8 py-3 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 text-white font-semibold hover:shadow-lg">

                    Simpan Pesanan

                </button>

            </div>

        </form>

    </div>

</div>

@endsection