@extends('user.layouts.app')

@section('title','Semua Produk')

@section('content')

<section class="bg-slate-50 py-16">

    <div class="max-w-7xl mx-auto px-6">

        {{-- Header --}}
        <div class="text-center mb-12">

            <p class="text-blue-700 font-semibold">
                Produk Kami
            </p>

            <h1 class="text-5xl font-bold mt-3">
                Semua Produk
            </h1>

            <p class="text-slate-500 mt-4">
                Temukan berbagai pilihan kaca dan aluminium berkualitas premium.
            </p>

        </div>

        {{-- Search + Filter --}}
        <div class="flex flex-col lg:flex-row gap-5 justify-between items-center mb-10">

            <form action="{{ route('products.index') }}"
                  method="GET"
                  class="flex w-full lg:flex-1">

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari produk..."
                    class="w-full border border-slate-300 rounded-l-xl px-5 py-3 focus:outline-none focus:ring-2 focus:ring-blue-700">

                <button
                    class="bg-[#0B3A75] text-white px-8 rounded-r-xl hover:bg-blue-800">

                    Cari

                </button>

            </form>

            <div class="flex flex-wrap gap-3">

                <a href="{{ route('products.index') }}"
                   class="px-5 py-2 rounded-full border hover:bg-blue-700 hover:text-white transition">

                    Semua

                </a>

                @foreach($categories as $category)

                    <a href="{{ route('products.category',$category->id) }}"
                       class="px-5 py-2 rounded-full border hover:bg-blue-700 hover:text-white transition">

                        {{ $category->nama_kategori }}

                    </a>

                @endforeach

            </div>

        </div>

        {{-- Grid Produk --}}
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-8">

            @forelse($products as $product)

            <div class="group bg-white rounded-3xl border border-slate-200 shadow-sm hover:shadow-xl transition duration-300 overflow-hidden flex flex-col">

                {{-- Foto --}}
                <div class="relative overflow-hidden">

                    <img
                        src="{{ asset('storage/'.$product->gambar) }}"
                        class="w-full h-64 object-cover group-hover:scale-105 transition duration-500">

                    @if($product->stok > 0)

                    <span class="absolute top-4 left-4 bg-white text-green-700 text-xs font-bold px-4 py-2 rounded-full shadow-lg border">
    ✓ Ready Stock
</span>

                    @else

                    <span class="absolute top-4 left-4 bg-red-600 text-white text-xs px-4 py-2 rounded-full">

                        Habis

                    </span>

                    @endif

                </div>

                {{-- Isi --}}
                <div class="p-6 flex flex-col flex-grow">

                    <span class="text-blue-700 font-semibold text-sm">

                        {{ $product->jenis_kaca }}

                    </span>

                    <h3 class="text-2xl font-bold mt-2 leading-tight">

                        {{ $product->nama_produk }}

                    </h3>

                    <p class="text-slate-500 text-sm mt-3 line-clamp-2">

                        {{ $product->deskripsi }}

                    </p>

                    <div class="mt-5 space-y-1 text-sm text-slate-600">

                        <p>

                            Ketebalan :
                            <strong>{{ $product->ketebalan }} mm</strong>

                        </p>

                        <p>

                            Berat :
                            <strong>{{ $product->berat }} kg</strong>

                        </p>

                        <p>

                            Stok :
                            <strong>{{ $product->stok }}</strong>

                        </p>

                    </div>

                    <div class="mt-auto">

                        <hr class="my-5">

                        <p class="text-sm text-slate-500">

                            Harga

                        </p>

                        <h4 class="text-2xl font-bold text-blue-700">

                            Rp {{ number_format($product->harga,0,',','.') }}

                        </h4>

                        <div class="flex gap-3 mt-5">

                            <a href="{{ route('products.show',$product->slug) }}"
                               class="flex-1 bg-[#0B3A75] text-white rounded-xl py-3 flex justify-center items-center gap-2 hover:bg-blue-800 transition">

                                👁

                                Detail

                            </a>

                            <form action="{{ route('cart.store',$product->id) }}"
                                  method="POST">

                                @csrf

                                <button
                                    class="w-14 h-12 border rounded-xl hover:bg-slate-100 transition flex items-center justify-center">

                                    🛒

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

            @empty

            <div class="col-span-4 text-center py-20">

                <h3 class="text-2xl font-bold text-slate-500">

                    Produk tidak ditemukan.

                </h3>

            </div>

            @endforelse

        </div>

        {{-- Pagination --}}
        <div class="mt-12 flex justify-center">

            {{ $products->links() }}

        </div>

    </div>

</section>

@endsection