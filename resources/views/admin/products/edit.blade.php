@extends('layouts.admin')

@section('title', 'Edit Produk')

@section('content')

<div class="max-w-5xl mx-auto">

    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-8">

        <div class="mb-8">

            <h2 class="text-3xl font-bold text-slate-800">
                Edit Produk
            </h2>

            <p class="text-slate-500 mt-2">
                Perbarui informasi produk Bening'Art.
            </p>

        </div>

        <form
            action="{{ route('admin.products.update', $product) }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- Kategori --}}
                <div>

                    <label class="font-semibold text-slate-700">
                        Kategori
                    </label>

                    <select
                        name="category_id"
                        class="mt-2 w-full rounded-xl border-slate-300">

                        @foreach($categories as $category)

                            <option
                                value="{{ $category->id }}"
                                {{ $product->category_id == $category->id ? 'selected' : '' }}>

                                {{ $category->nama_kategori }}

                            </option>

                        @endforeach

                    </select>

                </div>

                {{-- Nama Produk --}}
                <div>

                    <label class="font-semibold">
                        Nama Produk
                    </label>

                    <input
                        type="text"
                        name="nama_produk"
                        value="{{ old('nama_produk', $product->nama_produk) }}"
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
                        value="{{ old('jenis_kaca', $product->jenis_kaca) }}"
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
                        value="{{ old('ketebalan', $product->ketebalan) }}"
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
                        value="{{ old('harga', $product->harga) }}"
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
                        value="{{ old('berat', $product->berat) }}"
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
                        value="{{ old('stok', $product->stok) }}"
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

                        <option value="Aktif"
                            {{ $product->status == 'Aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="Nonaktif"
                            {{ $product->status == 'Nonaktif' ? 'selected' : '' }}>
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
                    class="mt-2 w-full rounded-xl border-slate-300">{{ old('deskripsi', $product->deskripsi) }}</textarea>

            </div>

            {{-- Gambar --}}
            <div class="mt-6">

                <label class="font-semibold">
                    Gambar Produk
                </label>

                @if($product->gambar)

                    <img
                        src="{{ asset('storage/'.$product->gambar) }}"
                        class="w-32 h-32 object-cover rounded-xl border my-4">

                @endif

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

                    Update Produk

                </button>

            </div>

        </form>

    </div>

</div>

@endsection