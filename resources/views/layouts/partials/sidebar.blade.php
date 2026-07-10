<aside
    class="w-72 h-screen bg-white border-r border-slate-200 shadow-sm flex flex-col sticky top-0">

    {{-- Logo --}}
    <div class="h-24 flex items-center justify-center border-b border-slate-200">

        <a href="{{ route('admin.dashboard') }}">

            <img
                src="{{ asset('images/logo_beningart.png') }}"
                alt="Bening'Art"
                class="h-16 w-auto object-contain transition duration-300 hover:scale-105">

        </a>

    </div>

    {{-- Menu --}}
    <nav class="flex-1 overflow-y-auto px-5 py-6">

        <p class="text-xs uppercase tracking-widest text-slate-400 font-bold mb-3">
            Main
        </p>

        <a href="{{ route('admin.dashboard') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-xl mb-2 transition-all duration-300
            {{ request()->routeIs('admin.dashboard')
                ? 'bg-[#0B3A75] text-white shadow'
                : 'text-slate-600 hover:bg-slate-100' }}">

            <x-heroicon-o-home class="w-5 h-5"/>

            Dashboard

        </a>

        <p class="text-xs uppercase tracking-widest text-slate-400 font-bold mt-8 mb-3">
            Master Data
        </p>

        <a href="{{ route('admin.categories.index') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-xl mb-2 transition-all duration-300
            {{ request()->routeIs('admin.categories.*')
                ? 'bg-[#0B3A75] text-white shadow'
                : 'text-slate-600 hover:bg-slate-100' }}">

            <x-heroicon-o-folder class="w-5 h-5"/>

            Kategori

        </a>

        <a href="{{ route('admin.products.index') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-xl mb-2 transition-all duration-300
            {{ request()->routeIs('admin.products.*')
                ? 'bg-[#0B3A75] text-white shadow'
                : 'text-slate-600 hover:bg-slate-100' }}">

            <x-heroicon-o-squares-2x2 class="w-5 h-5"/>

            Produk

        </a>

        <p class="text-xs uppercase tracking-widest text-slate-400 font-bold mt-8 mb-3">
            Transaksi
        </p>

        <a href="{{ route('admin.orders.index') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-xl mb-2 transition-all duration-300
            {{ request()->routeIs('admin.orders.*')
                ? 'bg-[#0B3A75] text-white shadow'
                : 'text-slate-600 hover:bg-slate-100' }}">

            <x-heroicon-o-shopping-bag class="w-5 h-5"/>

            Pesanan

        </a>

        <a href="{{ route('admin.payments.index') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-xl mb-2 transition-all duration-300
            {{ request()->routeIs('admin.payments.*')
                ? 'bg-[#0B3A75] text-white shadow'
                : 'text-slate-600 hover:bg-slate-100' }}">

            <x-heroicon-o-credit-card class="w-5 h-5"/>

            Pembayaran

        </a>

        <a href="{{ route('admin.custom-orders.index') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-300
            {{ request()->routeIs('admin.custom-orders.*')
                ? 'bg-[#0B3A75] text-white shadow'
                : 'text-slate-600 hover:bg-slate-100' }}">

            <x-heroicon-o-pencil-square class="w-5 h-5"/>

            Pesanan Custom

        </a>

    </nav>

    {{-- Logout --}}
    <div class="border-t border-slate-200 p-5">

        <form method="POST" action="{{ route('logout') }}">

            @csrf

            <button
                type="submit"
                class="w-full rounded-xl border border-red-200 py-3 text-red-600 font-semibold hover:bg-red-500 hover:text-white transition-all">

                <div class="flex items-center justify-center gap-2">

                    <x-heroicon-o-arrow-right-on-rectangle class="w-5 h-5"/>

                    Logout

                </div>

            </button>

        </form>

    </div>

</aside>