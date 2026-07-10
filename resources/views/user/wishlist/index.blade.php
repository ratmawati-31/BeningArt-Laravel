@extends('user.layouts.app')

@section('title', 'Wishlist Saya')

@section('content')

<section class="bg-slate-50 py-16 min-h-screen">

    <div class="max-w-7xl mx-auto px-6">

        <h1 class="text-3xl lg:text-4xl font-bold text-slate-800 mb-8">
            ❤️ Wishlist Saya
        </h1>

        @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6 relative">
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6 relative">
            {{ session('error') }}
        </div>
        @endif

        @if($wishlists->count() > 0)
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100 text-slate-500 uppercase text-xs tracking-wider">
                                <th class="p-6">Produk</th>
                                <th class="p-6">Harga</th>
                                <th class="p-6">Status</th>
                                <th class="p-6 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($wishlists as $wishlist)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="p-6">
                                    <div class="flex items-center gap-4">
                                        <img src="{{ asset('storage/'.$wishlist->product->gambar) }}" alt="{{ $wishlist->product->nama_produk }}" class="w-20 h-20 object-cover rounded-xl shadow-sm">
                                        <div>
                                            <a href="{{ route('products.show', $wishlist->product->slug) }}" class="font-bold text-lg text-blue-700 hover:underline">
                                                {{ $wishlist->product->nama_produk }}
                                            </a>
                                            <p class="text-slate-500 text-sm mt-1">{{ $wishlist->product->jenis_kaca }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-6 font-semibold text-slate-700">
                                    Rp {{ number_format($wishlist->product->harga, 0, ',', '.') }}
                                </td>
                                <td class="p-6">
                                    @if($wishlist->product->stok > 0)
                                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">Tersedia</span>
                                    @else
                                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold">Habis</span>
                                    @endif
                                </td>
                                <td class="p-6 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        
                                        @if($wishlist->product->stok > 0)
                                        <!-- Tambah ke Keranjang -->
                                        <form action="{{ route('cart.store', $wishlist->product) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="bg-[#0B3A75] text-white px-4 py-2 rounded-lg hover:bg-blue-800 transition text-sm font-semibold" title="Tambah ke Keranjang">
                                                🛒
                                            </button>
                                        </form>
                                        @endif

                                        <!-- Hapus Wishlist -->
                                        <form action="{{ route('wishlist.destroy', $wishlist->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini dari wishlist?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-red-100 text-red-600 px-4 py-2 rounded-lg hover:bg-red-200 transition text-sm font-semibold" title="Hapus dari Wishlist">
                                                🗑️
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-12 text-center">
                <div class="text-6xl mb-6">💔</div>
                <h2 class="text-2xl font-bold text-slate-700 mb-4">Wishlist Anda masih kosong</h2>
                <p class="text-slate-500 mb-8 max-w-md mx-auto">Anda belum menambahkan produk apapun ke daftar wishlist. Yuk, cari produk kaca terbaik untuk kebutuhan Anda!</p>
                <a href="{{ route('products.index') }}" class="bg-[#0B3A75] text-white px-8 py-4 rounded-xl font-semibold hover:bg-blue-800 transition inline-block">
                    Belanja Sekarang
                </a>
            </div>
        @endif

    </div>

</section>

@endsection
