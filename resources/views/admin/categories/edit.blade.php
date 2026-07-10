@extends('layouts.admin')

@section('title', 'Edit Kategori')

@section('content')

<div class="max-w-3xl mx-auto">

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">

        <h2 class="text-2xl font-bold text-gray-800 mb-6">

            Edit Kategori

        </h2>

        <form
            action="{{ route('admin.categories.update', $category) }}"
            method="POST">

            @csrf

            @method('PUT')

            <div class="mb-5">

                <label class="block text-gray-700 font-medium mb-2">

                    Nama Kategori

                </label>

                <input
                    type="text"
                    name="nama_kategori"
                    value="{{ old('nama_kategori', $category->nama_kategori) }}"
                    class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-sky-400 focus:outline-none">

                @error('nama_kategori')

                    <p class="text-red-500 text-sm mt-2">

                        {{ $message }}

                    </p>

                @enderror

            </div>

            <div class="mb-6">

                <label class="block text-gray-700 font-medium mb-2">

                    Deskripsi

                </label>

                <textarea
                    name="deskripsi"
                    rows="5"
                    class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-sky-400 focus:outline-none">{{ old('deskripsi', $category->deskripsi) }}</textarea>

            </div>

            <div class="flex justify-end gap-3">

                <a href="{{ route('admin.categories.index') }}"
                    class="px-5 py-3 rounded-xl bg-gray-200 hover:bg-gray-300">

                    Batal

                </a>

                <button
                    type="submit"
                    class="px-6 py-3 rounded-xl bg-amber-500 hover:bg-amber-600 text-white">

                    Update

                </button>

            </div>

        </form>

    </div>

</div>

@endsection