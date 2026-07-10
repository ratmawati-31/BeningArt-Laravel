<header
x-data="{ profileOpen:false, notifOpen:false }"
class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-slate-200 h-20 flex items-center justify-between px-8">

    <!-- Left -->
    <div>

        <h1 class="text-2xl font-bold text-slate-800">
            @yield('title')
        </h1>

        <p class="text-sm text-slate-500">
            Selamat datang di Dashboard Admin Bening'Art
        </p>

    </div>

    <!-- Right -->
    <div class="flex items-center gap-5">

        <!-- Search -->
        <form action="" method="GET">

            <div class="relative">

                <x-heroicon-o-magnifying-glass
                    class="absolute left-4 top-3.5 w-5 h-5 text-slate-400"/>

                <input
                    type="text"
                    name="search"
                    placeholder="Cari..."
                    value="{{ request('search') }}"
                    class="w-72 rounded-full border border-slate-200 bg-slate-50 pl-11 pr-4 py-3
                           focus:outline-none
                           focus:ring-2
                           focus:ring-blue-200">

            </div>

        </form>

        <!-- Notification -->
        <div class="relative z-[9999]">

            <button
                @click="notifOpen=!notifOpen"
                class="relative w-11 h-11 rounded-full bg-slate-100 hover:bg-blue-100 transition flex items-center justify-center">

                <x-heroicon-o-bell class="w-6 h-6 text-slate-700"/>

                <span class="absolute top-2 right-2 w-2.5 h-2.5 rounded-full bg-red-500"></span>

            </button>

            <div
                x-show="notifOpen"
                @click.away="notifOpen=false"
                x-transition
                class="absolute right-0 mt-3 w-80 rounded-2xl bg-white shadow-xl border border-slate-200 overflow-hidden">

                <div class="px-5 py-4 border-b">

                    <h3 class="font-bold text-slate-800">
                        Notifikasi
                    </h3>

                </div>

                <div class="divide-y">

                    <div class="px-5 py-4 hover:bg-slate-50">

                        <p class="font-medium">
                            Pesanan baru masuk
                        </p>

                        <span class="text-xs text-slate-500">
                            2 menit yang lalu
                        </span>

                    </div>

                    <div class="px-5 py-4 hover:bg-slate-50">

                        <p class="font-medium">
                            Pembayaran menunggu verifikasi
                        </p>

                        <span class="text-xs text-slate-500">
                            15 menit yang lalu
                        </span>

                    </div>

                    <div class="px-5 py-4 hover:bg-slate-50">

                        <p class="font-medium">
                            Pesanan custom baru
                        </p>

                        <span class="text-xs text-slate-500">
                            Hari ini
                        </span>

                    </div>

                </div>

            </div>

        </div>

        <!-- Profile -->
        @auth

        <div class="relative">

            <button
                @click="profileOpen=!profileOpen"
                class="flex items-center gap-3">

                <div
                    class="w-11 h-11 rounded-full bg-[#0B3A75] text-white flex items-center justify-center font-bold">

                    {{ strtoupper(substr(Auth::user()->name,0,1)) }}

                </div>

                <div class="text-left hidden md:block">

                    <p class="font-semibold text-slate-800">

                        {{ Auth::user()->name }}

                    </p>

                    <span class="text-xs text-slate-500">

                        Administrator

                    </span>

                </div>

                <x-heroicon-o-chevron-down class="w-4 h-4 text-slate-500"/>

            </button>

            <div
                x-show="profileOpen"
                @click.away="profileOpen=false"
                x-transition
                class="absolute right-0 mt-3 w-56 bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden">

                <div class="px-5 py-4 border-b">

                    <p class="font-bold">

                        {{ Auth::user()->name }}

                    </p>

                    <p class="text-sm text-slate-500">

                        {{ Auth::user()->email }}

                    </p>

                </div>

                <a
                href="{{ route('admin.profile') }}"
                class="flex items-center gap-3 px-5 py-3 hover:bg-slate-50">

                    <x-heroicon-o-user class="w-5 h-5"/>

                    Profil Saya

                </a>

                <form
                    method="POST"
                    action="{{ route('logout') }}">

                    @csrf

                    <button
                        class="w-full flex items-center gap-3 px-5 py-3 hover:bg-red-50 text-red-600">

                        <x-heroicon-o-arrow-right-on-rectangle class="w-5 h-5"/>

                        Logout

                    </button>

                </form>

            </div>

        </div>

        @endauth

    </div>

</header>