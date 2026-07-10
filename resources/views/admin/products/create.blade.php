@extends('layouts.admin')

@section('title', 'Tambah Produk')

@section('content')

<div class="max-w-5xl mx-auto">

    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-8">

        <div class="mb-8">

            <h2 class="text-3xl font-bold text-slate-800">
                Tambah Produk
            </h2>

            <p class="text-slate-500 mt-2">
                Tambahkan produk baru ke katalog Bening'Art.
            </p>

        </div>

        <form
            action="{{ route('admin.products.store') }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- Kategori --}}
                <div>

                    <label class="font-semibold text-slate-700">
                        Kategori
                    </label>

                    <select
                        name="category_id"
                        class="mt-2 w-full rounded-xl border-slate-300 focus:ring-sky-400">

                        <option value="">Pilih Kategori</option>

                        @foreach($categories as $category)

                            <option
                                value="{{ $category->id }}">

                                {{ $category->nama_kategori }}

                            </option>

                        @endforeach

                    </select>

                </div>

                {{-- Nama Produk --}}
                <div>

                    <label class="font-semibold text-slate-700">

                        Nama Produk

                    </label>

                    <input
                        type="text"
                        name="nama_produk"
                        class="mt-2 w-full rounded-xl border-slate-300">

                </div>

                {{-- Jenis Kaca --}}
                <div>

                    <label class="font-semibold">

                        Jenis Produk

                    </label>

                    <input
                        type="text"
                        name="jenis_kaca"
                        class="mt-2 w-full rounded-xl border-slate-300">

                </div>

                {{-- Ketebalan --}}
                <div>

                    <label class="font-semibold">

                        Ketebalan (mm)

                    </label>

                    <input
                        type="number"
                        step="0.1"
                        name="ketebalan"
                        class="mt-2 w-full rounded-xl border-slate-300">

                </div>

                {{-- Harga --}}
                <div>

                    <label class="font-semibold">

                        Harga

                    </label>

                    <input
                        type="number"
                        name="harga"
                        class="mt-2 w-full rounded-xl border-slate-300">

                </div>

                {{-- Berat --}}
                <div>

                    <label class="font-semibold">

                        Berat (Kg)

                    </label>

                    <input
                        type="number"
                        step="0.01"
                        name="berat"
                        class="mt-2 w-full rounded-xl border-slate-300">

                </div>

                {{-- Stok --}}
                <div>

                    <label class="font-semibold">

                        Stok

                    </label>

                    <input
                        type="number"
                        name="stok"
                        class="mt-2 w-full rounded-xl border-slate-300">

                </div>

                {{-- Status --}}
                <div>

                    <label class="font-semibold">

                        Status

                    </label>

                    <select
                        name="status"
                        class="mt-2 w-full rounded-xl border-slate-300">

                        <option value="Aktif">

                            Aktif

                        </option>

                        <option value="Nonaktif">

                            Nonaktif

                        </option>

                    </select>

                </div>

            </div>

            {{-- Deskripsi --}}

            <div class="mt-6">

                <label class="font-semibold">

                    Deskripsi

                </label>

                <textarea
                    rows="5"
                    name="deskripsi"
                    class="mt-2 w-full rounded-xl border-slate-300"></textarea>

            </div>

            {{-- Upload Gambar --}}

            <div class="mt-6">

                <label class="font-semibold">

                    Gambar Produk

                </label>

                <input
                    type="file"
                    name="gambar"
                    class="mt-2 w-full border rounded-xl p-3">

            </div>

            <div class="flex justify-end gap-3 mt-8">

                <a
                    href="{{ route('admin.products.index') }}"
                    class="px-6 py-3 rounded-xl bg-slate-200 hover:bg-slate-300">

                    Batal

                </a>

                <button
                    class="px-6 py-3 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 text-white hover:shadow-lg">

                    Simpan Produk

                </button>

            </div>

        </form>

    </div>

</div>

@endsection