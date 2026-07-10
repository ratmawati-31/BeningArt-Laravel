@php
use Illuminate\Support\Facades\Auth;
@endphp

<!-- ================= TOP BAR ================= -->
<div class="bg-[#0B3A75] text-white text-sm hidden md:block">
    <div class="max-w-7xl mx-auto flex justify-between items-center py-2 px-6">
        <div class="flex items-center gap-8">
            <span>📍 Jl. Raya Bengkalis No.123, Bengkalis</span>
            <span>📞 0812-3456-7890</span>
            <span>✉ info@beningart.com</span>
        </div>
        <div class="flex items-center gap-8">
            <a href="{{ route('about.index') }}" class="hover:text-sky-300">Tentang Kami</a>
            <a href="{{ route('help.index') }}" class="hover:text-sky-300">Bantuan</a>
        </div>
    </div>
</div>

<!-- ================= NAVBAR ================= -->
<nav class="bg-white shadow-sm sticky top-0 z-50">
<div class="max-w-7xl mx-auto flex items-center justify-between px-6 py-4">

    <!-- Logo -->
    <a href="{{ route('home') }}">
        <img src="{{ asset('images/logo_beningart.png') }}" class="h-12 w-auto object-contain">
    </a>

    <!-- Menu -->
    <div class="hidden lg:flex items-center gap-8 font-medium">
        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-blue-700 font-bold' : 'hover:text-blue-700' }}">Beranda</a>
        <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'text-blue-700 font-bold' : 'hover:text-blue-700' }}">Produk</a>
        <a href="{{ route('custom.index') }}" class="{{ request()->routeIs('custom.*') ? 'text-blue-700 font-bold' : 'hover:text-blue-700' }}">Pesanan Custom</a>
        <a href="{{ route('about.index') }}" class="{{ request()->routeIs('about.index') ? 'text-blue-700 font-bold' : 'hover:text-blue-700' }}">Tentang Kami</a>
        <a href="{{ route('contact.index') }}" class="{{ request()->routeIs('contact.index') ? 'text-blue-700 font-bold' : 'hover:text-blue-700' }}">Kontak</a>
        <a href="{{ route('help.index') }}" class="{{ request()->routeIs('help.index') ? 'text-blue-700 font-bold' : 'hover:text-blue-700' }}">Bantuan</a>
    </div>

    <!-- Right -->
    <div class="flex items-center gap-5">

        <!-- Search -->
        <form action="{{ route('products.index') }}" method="GET" class="hidden md:flex relative">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari..." class="w-48 pl-4 pr-10 py-2 border rounded-full text-sm focus:outline-none focus:border-blue-500">
            <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-blue-700">
                <i class="fas fa-search"></i>
            </button>
        </form>

        <!-- Cart -->
        <a href="{{ route('cart.index') }}" class="relative text-gray-700 hover:text-blue-700 text-xl">
            <i class="fas fa-shopping-cart"></i>
            @if(count(session('cart',[]))>0)
            <span class="absolute -top-2 -right-2 bg-blue-700 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                {{ count(session('cart',[])) }}
            </span>
            @endif
        </a>

        @guest
        <div class="flex items-center gap-3">
            <a href="{{ route('login') }}" class="text-blue-700 font-medium hover:underline">Login</a>
            <a href="{{ route('register') }}" class="bg-[#0B3A75] text-white px-5 py-2 rounded-full hover:bg-blue-800 text-sm font-medium">Register</a>
        </div>
        @endguest

        @auth
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open" @click.away="open = false" class="flex items-center gap-2 focus:outline-none hover:text-blue-700">
                @if(Auth::user()->foto_profil ?? false)
                    <img src="{{ asset('storage/'.Auth::user()->foto_profil) }}" class="w-8 h-8 rounded-full object-cover">
                @else
                    <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center font-bold">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                @endif
                <span class="font-medium hidden md:block">{{ Auth::user()->name }}</span>
                <i class="fas fa-chevron-down text-xs"></i>
            </button>

            <!-- Dropdown -->
            <div x-show="open"
                @click.away="open = false"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-75"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="absolute right-0 mt-3 w-48 bg-white border shadow-lg rounded-xl overflow-hidden z-[100]" style="display: none;">
                <a href="{{ route('profile.edit') }}" class="block px-4 py-3 hover:bg-slate-50 transition border-b">
                    <i class="fas fa-user mr-2 text-slate-400"></i> Profil Saya
                </a>
                <a href="{{ route('user.orders') }}" class="block px-4 py-3 hover:bg-slate-50 transition border-b">
                    <i class="fas fa-box mr-2 text-slate-400"></i> Pesanan Saya
                </a>
                <form action="{{ route('logout') }}" method="POST" class="block w-full">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-3 text-red-600 hover:bg-red-50 transition">
                        <i class="fas fa-sign-out-alt mr-2"></i> Logout
                    </button>
                </form>
            </div>
        </div>
        @endauth

    </div>
</div>
</nav>