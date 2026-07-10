@extends('user.layouts.app')

@section('title', $product->nama_produk)

@section('content')

<section class="bg-slate-50 py-20">

    <div class="max-w-7xl mx-auto px-6">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12">

            <!-- Gambar Produk -->
            <div>

                <img
                    src="{{ asset('storage/'.$product->gambar) }}"
                    alt="{{ $product->nama_produk }}"
                    class="w-full h-auto object-cover rounded-3xl shadow-lg">

            </div>

            <!-- Detail Produk -->
            <div>

                <div class="flex items-center gap-4">
                    <p class="text-blue-700 font-semibold">

                        {{ $product->jenis_kaca }}

                    </p>
                </div>

                <h1 class="text-3xl lg:text-5xl font-bold mt-3 leading-tight">

                    {{ $product->nama_produk }}

                </h1>

                <h2 class="text-3xl lg:text-4xl font-bold text-blue-700 mt-6">

                    Rp {{ number_format($product->harga,0,',','.') }}

                </h2>

                <div class="grid grid-cols-2 gap-4 lg:gap-5 mt-8 lg:mt-10">

                    <div class="bg-white rounded-2xl p-5 shadow">

                        <p class="text-slate-500">
                            Ketebalan
                        </p>

                        <h3 class="font-bold mt-2">

                            {{ $product->ketebalan }} mm

                        </h3>

                    </div>

                    <div class="bg-white rounded-2xl p-5 shadow">

                        <p class="text-slate-500">
                            Berat
                        </p>

                        <h3 class="font-bold mt-2">

                            {{ $product->berat }} Kg

                        </h3>

                    </div>

                    <div class="bg-white rounded-2xl p-5 shadow">

                        <p class="text-slate-500">
                            Stok
                        </p>

                        <h3 class="font-bold mt-2">

                            {{ $product->stok }}

                        </h3>

                    </div>

                    <div class="bg-white rounded-2xl p-5 shadow">

                        <p class="text-slate-500">
                            Status
                        </p>

                        <h3 class="font-bold mt-2 text-green-600">

                            {{ $product->status }}

                        </h3>

                    </div>

                </div>

                <div class="mt-10">

                    <h3 class="text-2xl font-bold">

                        Deskripsi

                    </h3>

                    <p class="text-slate-600 text-sm lg:text-base leading-7 lg:leading-8 mt-4">

                        {{ $product->deskripsi }}

                    </p>

                </div>

                

                <div class="mt-10 flex flex-col sm:flex-row gap-4">

                <form action="{{ route('cart.store', $product) }}" method="POST">

                    @csrf

                    <button
                        type="submit"
                        class="w-full sm:w-auto bg-[#0B3A75] text-white px-8 py-4 rounded-xl hover:bg-blue-800 transition text-center">

                        🛒 Tambah ke Keranjang

                    </button>

                </form>

                <a
                    href="{{ route('products.index') }}"
                    class="w-full sm:w-auto border border-slate-300 px-8 py-4 rounded-xl hover:bg-slate-100 text-center">

                    Kembali

                </a>

            </div>

            </div>

        </div>

    </div>

</section>

@endsection