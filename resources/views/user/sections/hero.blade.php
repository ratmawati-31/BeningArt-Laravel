<section class="relative overflow-hidden bg-white">

    <!-- Background Hero -->
    <div class="relative h-[720px]">

        <!-- Gambar -->
        <img
            src="{{ asset('images/hero-glass.png') }}"
            alt="Hero"
            class="absolute inset-0 w-full h-full object-cover">

        <!-- Gradasi Putih -->
        <div class="absolute inset-0 bg-gradient-to-r from-white via-white/90 to-transparent"></div>

        <!-- Content -->
        <div class="relative z-10 max-w-7xl mx-auto h-full flex items-center px-6">

            <div class="max-w-xl">

                <p class="text-blue-700 font-semibold text-lg mb-4">
                    Selamat Datang di Bening'Art
                </p>

                <h1 class="text-6xl font-bold leading-tight text-slate-900">

                    Solusi Kaca & Aluminium

                    <span class="text-blue-700">
                        Berkualitas untuk Anda
                    </span>

                </h1>

                <p class="mt-8 text-slate-600 text-xl leading-9">

                    Menyediakan berbagai jenis kaca,
                    aluminium, pintu, jendela, partisi,
                    dan kebutuhan interior modern dengan
                    kualitas premium serta pelayanan terbaik.

                </p>

                <div class="mt-10 flex gap-5">

                    <a href="{{ route('products.index') }}"
                        class="px-8 py-4 rounded-xl bg-[#0B3A75] text-white font-semibold shadow-lg hover:bg-blue-800 duration-300">

                        Lihat Produk →

                    </a>

                    <a href="{{ route('custom.create') }}"
                        class="px-8 py-4 rounded-xl border-2 border-[#0B3A75] text-[#0B3A75] font-semibold hover:bg-[#0B3A75] hover:text-white duration-300">

                        Pesanan Custom

                    </a>

                </div>

            </div>

        </div>

        <!-- Slider Indicator -->
        <div class="absolute bottom-10 left-1/2 -translate-x-1/2 flex gap-2">

            <div class="w-10 h-1 rounded-full bg-blue-700"></div>

            <div class="w-2 h-2 rounded-full bg-slate-300"></div>

            <div class="w-2 h-2 rounded-full bg-slate-300"></div>

        </div>

    </div>

</section>