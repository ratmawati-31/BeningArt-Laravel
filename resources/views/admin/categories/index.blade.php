@extends('layouts.admin')

@section('title', 'Kategori')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">

        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                Kategori Produk
            </h1>

            <p class="text-gray-500 mt-1">
                Kelola seluruh kategori produk Bening'Art.
            </p>
        </div>

        <a href="{{ route('admin.categories.create') }}"
            class="bg-sky-500 hover:bg-sky-600 text-white px-5 py-3 rounded-xl shadow transition">

            + Tambah Kategori

        </a>

    </div>

    {{-- Alert Success --}}
    @if(session('success'))

        <div class="bg-green-100 border border-green-300 text-green-700 px-5 py-4 rounded-xl">

            {{ session('success') }}

        </div>

    @endif

    {{-- Card Table --}}
    <div class="bg-white rounded-2xl shadow-sm hover:shadow-md transition-shadow duration-300 overflow-hidden border border-slate-200">

        <table class="min-w-full">

            <thead class="bg-gray-50">

                <tr>

                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">
                        No
                    </th>

                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">
                        Nama Kategori
                    </th>

                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">
                        Deskripsi
                    </th>

                    <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">
                        Aksi
                    </th>

                </tr>

            </thead>

            <tbody>

            @forelse($categories as $category)

                <tr class="border-t hover:bg-gray-50 transition">

                    <td class="px-6 py-4">

                        {{ $loop->iteration }}

                    </td>

                    <td class="px-6 py-4 font-medium text-gray-800">

                        {{ $category->nama_kategori }}

                    </td>

                    <td class="px-6 py-4 text-gray-600">

                        {{ $category->deskripsi }}

                    </td>

                    <td class="px-6 py-4">

                        <div class="flex justify-center gap-2">

                            <a href="{{ route('admin.categories.edit', $category) }}"
                                class="p-2 rounded-lg bg-yellow-100 text-yellow-600 hover:bg-yellow-500 hover:text-white transition shadow-sm hover:shadow">

                                <x-heroicon-o-pencil-square class="w-5 h-5"/>

                            </a>

                            <form
                                action="{{ route('admin.categories.destroy', $category) }}"
                                method="POST">

                                @csrf
                                @method('DELETE')

                                <button
                                    onclick="return confirm('Yakin ingin menghapus kategori ini?')"
                                    class="p-2 rounded-lg bg-red-100 text-red-600 hover:bg-red-500 hover:text-white transition shadow-sm hover:shadow">

                                    <x-heroicon-o-trash class="w-5 h-5"/>

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="4" class="text-center py-10 text-gray-400">

                        Belum ada data kategori.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

    {{-- Pagination --}}
    <div>

        {{ $categories->links() }}

    </div>

</div>

@endsection