@extends('layouts.app')

@section('title', 'GlassStore - Toko Kaca Modern & Terpercaya')

@section('content')
<div class="space-y-16 py-6 max-w-7xl mx-auto">
    <!-- Hero Section with Glassmorphism & Gradient -->
    <div class="relative rounded-3xl overflow-hidden bg-gradient-to-br from-slate-950 via-slate-900 to-cyan-950 text-white shadow-2xl border border-slate-800">
        <!-- Decorative glass gradient overlay -->
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_30%_30%,rgba(20,184,166,0.15),transparent_50%)]"></div>
        <div class="absolute right-0 top-0 w-96 h-96 bg-cyan-500/10 rounded-full blur-3xl"></div>
        
        <div class="relative z-10 px-8 py-16 md:p-20 flex flex-col md:flex-row items-center justify-between gap-12">
            <div class="max-w-xl space-y-6 text-left">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-teal-500/10 text-teal-300 border border-teal-500/20">
                    Premium Glass Manufacturer
                </span>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold tracking-tight leading-none text-transparent bg-clip-text bg-gradient-to-r from-slate-100 via-teal-100 to-cyan-200">
                    Keindahan Transparan untuk Arsitektur Modern
                </h1>
                <p class="text-slate-400 text-sm md:text-base leading-relaxed">
                    Menyediakan berbagai jenis kaca berkualitas tinggi mulai dari Tempered, Laminated, hingga Cermin Kustom untuk kebutuhan estetika dan keamanan rumah serta bangunan Anda.
                </p>
                <div class="pt-4 flex flex-wrap gap-4">
                    <a href="#katalog" class="px-6 py-3 bg-gradient-to-r from-teal-500 to-cyan-500 text-white rounded-xl text-sm font-semibold shadow-lg shadow-teal-500/20 hover:from-teal-600 hover:to-cyan-600 transition duration-200">
                        Lihat Katalog
                    </a>
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="px-6 py-3 bg-slate-800/80 backdrop-blur border border-slate-700 text-slate-200 rounded-xl text-sm font-semibold hover:bg-slate-700 hover:text-white transition duration-200">
                            Masuk ke Dashboard Admin
                        </a>
                    @endauth
                </div>
            </div>
            
            <!-- Graphic Glass representation -->
            <div class="relative w-72 h-72 md:w-80 md:h-80 flex items-center justify-center">
                <!-- Stacked semi-transparent glass cards simulating glass layers -->
                <div class="absolute w-56 h-56 rounded-2xl bg-teal-500/10 border border-teal-500/30 backdrop-blur-md transform -rotate-12 hover:rotate-0 transition duration-500 shadow-xl"></div>
                <div class="absolute w-56 h-56 rounded-2xl bg-cyan-500/10 border border-cyan-500/30 backdrop-blur-lg transform rotate-6 hover:rotate-0 transition duration-500 shadow-xl"></div>
                <div class="absolute w-56 h-56 rounded-2xl bg-slate-100/5 border border-slate-100/20 backdrop-blur-xl transform -rotate-3 flex flex-col justify-between p-6 shadow-2xl">
                    <span class="text-xs font-bold text-teal-400 uppercase tracking-widest">Tempered Glass</span>
                    <div class="space-y-1">
                        <span class="block text-2xl font-bold text-white">100% Safe</span>
                        <span class="text-[10px] text-slate-400">High durability, impact resistant.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Glass Features Section -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="p-8 bg-white border border-slate-100 rounded-3xl shadow-sm space-y-4 hover:shadow-md transition duration-200">
            <div class="w-12 h-12 bg-teal-50 rounded-2xl flex items-center justify-center text-teal-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
            </div>
            <h3 class="text-lg font-bold text-slate-800">Keamanan Terjamin</h3>
            <p class="text-sm text-slate-500 leading-relaxed">
                Kaca tempered kami diproduksi melalui proses pemanasan ekstrem untuk memastikan kekuatan benturan hingga 5x lipat dari kaca biasa.
            </p>
        </div>

        <div class="p-8 bg-white border border-slate-100 rounded-3xl shadow-sm space-y-4 hover:shadow-md transition duration-200">
            <div class="w-12 h-12 bg-cyan-50 rounded-2xl flex items-center justify-center text-cyan-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
            </div>
            <h3 class="text-lg font-bold text-slate-800">Ukuran Kustom</h3>
            <p class="text-sm text-slate-500 leading-relaxed">
                Anda dapat memesan potongan kaca dengan ukuran kustom sesuai kebutuhan arsitektur jendela, partisi kantor, atau meja hias Anda.
            </p>
        </div>

        <div class="p-8 bg-white border border-slate-100 rounded-3xl shadow-sm space-y-4 hover:shadow-md transition duration-200">
            <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            </div>
            <h3 class="text-lg font-bold text-slate-800">Pemasangan Cepat</h3>
            <p class="text-sm text-slate-500 leading-relaxed">
                Didukung oleh tim teknisi profesional yang berpengalaman untuk memastikan kaca terpasang dengan presisi dan aman di lokasi Anda.
            </p>
        </div>
    </div>

    <!-- Product catalog placeholder -->
    <div id="katalog" class="space-y-6">
        <div class="text-center max-w-xl mx-auto space-y-2">
            <h2 class="text-3xl font-bold text-slate-800 tracking-tight">Katalog Produk Pilihan</h2>
            <p class="text-sm text-slate-500">Temukan produk kaca terbaik untuk melengkapi estetika rumah modern Anda.</p>
        </div>

        <!-- Catalog Placeholder Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Mock Product Card 1 -->
            <div class="bg-white rounded-2xl overflow-hidden border border-slate-100 shadow-sm flex flex-col hover:shadow-md transition duration-200">
                <div class="bg-slate-100 h-48 flex items-center justify-center text-slate-400 relative">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span class="absolute top-3 left-3 bg-teal-500 text-white text-[10px] font-bold px-2 py-1 rounded-md uppercase">Tempered</span>
                </div>
                <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                    <div class="space-y-1">
                        <span class="text-xs font-semibold text-teal-600">Kaca Tempered</span>
                        <h4 class="text-sm font-bold text-slate-800 leading-snug">Kaca Tempered Lembaran 8mm</h4>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-bold text-slate-800">Rp 450.000</span>
                        <span class="text-[10px] text-slate-500 font-medium bg-slate-50 border border-slate-100 rounded-md px-2 py-1">Stok: 50</span>
                    </div>
                </div>
            </div>

            <!-- Mock Product Card 2 -->
            <div class="bg-white rounded-2xl overflow-hidden border border-slate-100 shadow-sm flex flex-col hover:shadow-md transition duration-200">
                <div class="bg-slate-100 h-48 flex items-center justify-center text-slate-400 relative">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span class="absolute top-3 left-3 bg-cyan-500 text-white text-[10px] font-bold px-2 py-1 rounded-md uppercase">Laminated</span>
                </div>
                <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                    <div class="space-y-1">
                        <span class="text-xs font-semibold text-cyan-600">Kaca Laminated</span>
                        <h4 class="text-sm font-bold text-slate-800 leading-snug">Kaca Laminated Double Layer 10mm</h4>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-bold text-slate-800">Rp 850.000</span>
                        <span class="text-[10px] text-slate-500 font-medium bg-slate-50 border border-slate-100 rounded-md px-2 py-1">Stok: 24</span>
                    </div>
                </div>
            </div>

            <!-- Mock Product Card 3 -->
            <div class="bg-white rounded-2xl overflow-hidden border border-slate-100 shadow-sm flex flex-col hover:shadow-md transition duration-200">
                <div class="bg-slate-100 h-48 flex items-center justify-center text-slate-400 relative">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span class="absolute top-3 left-3 bg-indigo-500 text-white text-[10px] font-bold px-2 py-1 rounded-md uppercase">Cermin</span>
                </div>
                <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                    <div class="space-y-1">
                        <span class="text-xs font-semibold text-indigo-600">Kaca Cermin</span>
                        <h4 class="text-sm font-bold text-slate-800 leading-snug">Cermin Kustom Bevel Aesthetic 5mm</h4>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-bold text-slate-800">Rp 320.000</span>
                        <span class="text-[10px] text-slate-500 font-medium bg-slate-50 border border-slate-100 rounded-md px-2 py-1">Stok: 15</span>
                    </div>
                </div>
            </div>

            <!-- Mock Product Card 4 -->
            <div class="bg-white rounded-2xl overflow-hidden border border-slate-100 shadow-sm flex flex-col hover:shadow-md transition duration-200">
                <div class="bg-slate-100 h-48 flex items-center justify-center text-slate-400 relative">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span class="absolute top-3 left-3 bg-purple-500 text-white text-[10px] font-bold px-2 py-1 rounded-md uppercase">Matted</span>
                </div>
                <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                    <div class="space-y-1">
                        <span class="text-xs font-semibold text-purple-600">Kaca Buram / Frosted</span>
                        <h4 class="text-sm font-bold text-slate-800 leading-snug">Kaca Frosted (Sandblast) Kamar Mandi</h4>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-bold text-slate-800">Rp 500.000</span>
                        <span class="text-[10px] text-slate-500 font-medium bg-slate-50 border border-slate-100 rounded-md px-2 py-1">Stok: 35</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
