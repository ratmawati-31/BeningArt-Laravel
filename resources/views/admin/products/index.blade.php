@extends('layouts.admin')

@section('title', 'Produk')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

        <div>
            <h2 class="text-2xl font-bold text-slate-800">
                Manajemen Produk
            </h2>

            <p class="text-slate-500 text-sm mt-1">
                Kelola seluruh produk kaca dan aluminium Bening'Art.
            </p>
        </div>

        <div class="flex gap-3">

            <input
                type="text"
                placeholder="Cari produk..."
                class="px-4 py-2 rounded-xl border border-slate-200 focus:ring-2 focus:ring-sky-400 outline-none">

            <a
                href="{{ route('admin.products.create') }}"
                class="inline-flex items-center gap-2 bg-gradient-to-r from-sky-500 to-blue-600 text-white px-5 py-2 rounded-xl shadow hover:shadow-lg transition">

                <x-heroicon-o-plus class="w-5 h-5"/>

                Tambah Produk

            </a>

        </div>

    </div>

    @if(session('success'))

        <div class="bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded-xl">

            {{ session('success') }}

        </div>

    @endif

    {{-- Card --}}
    <div class="bg-white rounded-2xl shadow-sm hover:shadow-md transition-shadow duration-300 border border-slate-200 overflow-hidden">

        <div class="overflow-x-auto">

            <table class="min-w-full">

                <thead class="bg-slate-50">

                    <tr>

                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase">
                            Gambar
                        </th>

                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase">
                            Produk
                        </th>

                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase">
                            Kategori
                        </th>

                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase">
                            Harga
                        </th>

                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase">
                            Stok
                        </th>

                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase">
                            Status
                        </th>

                        <th class="px-6 py-4 text-center text-xs font-semibold uppercase">
                            Aksi
                        </th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-slate-100">

                @forelse($products as $product)

<tr class="hover:bg-slate-50 transition">

    <td class="px-6 py-4">

        @if($product->gambar)

            <img
                src="{{ asset('storage/'.$product->gambar) }}"
                class="w-16 h-16 rounded-xl object-cover border">

        @else

            <div class="w-16 h-16 rounded-xl bg-slate-100 flex items-center justify-center">

                <x-heroicon-o-photo class="w-8 h-8 text-slate-400"/>

            </div>

        @endif

    </td>

    <td class="px-6 py-4">

        <p class="font-semibold text-slate-800">

            {{ $product->nama_produk }}

        </p>

        <p class="text-xs text-slate-500">

            {{ $product->jenis_kaca }}

        </p>

    </td>

    <td class="px-6 py-4">

        {{ $product->category->nama_kategori }}

    </td>

    <td class="px-6 py-4 font-semibold text-sky-600">

        Rp {{ number_format($product->harga,0,',','.') }}

    </td>

    <td class="px-6 py-4">

        {{ $product->stok }}

    </td>

    <td class="px-6 py-4">

        @if($product->status=='Aktif')

            <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs">

                Aktif

            </span>

        @else

            <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs">

                Nonaktif

            </span>

        @endif

    </td>

    <td class="px-6 py-4">

        <div class="flex justify-center gap-2">

            <a
                href="{{ route('admin.products.edit',$product) }}"
                class="p-2 rounded-lg bg-yellow-100 text-yellow-600 hover:bg-yellow-500 hover:text-white transition shadow-sm hover:shadow">

                <x-heroicon-o-pencil-square class="w-5 h-5"/>

            </a>

            <form
                action="{{ route('admin.products.destroy',$product) }}"
                method="POST"
                onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

                @csrf

                @method('DELETE')

                <button
                    class="p-2 rounded-lg bg-red-100 text-red-600 hover:bg-red-500 hover:text-white transition shadow-sm hover:shadow">

                    <x-heroicon-o-trash class="w-5 h-5"/>

                </button>

            </form>

        </div>

    </td>

</tr>

@empty

<tr>

    <td colspan="7">

        <div class="py-20 text-center">

            <div class="mx-auto w-20 h-20 rounded-full bg-slate-100 flex items-center justify-center">

                <x-heroicon-o-cube class="w-10 h-10 text-slate-400"/>

            </div>

            <h3 class="mt-5 text-lg font-semibold text-slate-700">

                Belum ada produk

            </h3>

            <p class="text-slate-500 mt-2">

                Silakan tambahkan produk pertama.

            </p>

            <a
                href="{{ route('admin.products.create') }}"
                class="inline-flex items-center gap-2 mt-6 bg-gradient-to-r from-sky-500 to-blue-600 text-white px-6 py-3 rounded-xl">

                <x-heroicon-o-plus class="w-5 h-5"/>

                Tambah Produk

            </a>

        </div>

    </td>

</tr>

@endforelse

</tbody>

</table>

</div>

@if($products->hasPages())

<div class="p-5 border-t border-slate-100">

    {{ $products->links() }}

</div>

@endif

</div>

</div>

@endsection