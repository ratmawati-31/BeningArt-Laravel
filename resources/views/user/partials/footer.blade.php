<footer id="kontak" class="bg-[#0B3A75] text-white mt-20">

    <div class="max-w-7xl mx-auto px-6 py-16">

        {{-- Top --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">

            {{-- Logo --}}
            <div>

                <img
                    src="{{ asset('images/logo_beningart.png') }}"
                    alt="Bening'Art"
                    class="h-16 mb-6">

                <h3 class="text-xl font-bold mb-4">
                    Solusi Kaca & Aluminium Berkualitas
                </h3>

                <p class="text-blue-100 leading-8 text-sm">

                    Menyediakan berbagai produk kaca,
                    aluminium, cermin, pintu,
                    jendela, partisi,
                    railing hingga kebutuhan interior
                    dengan kualitas terbaik
                    serta pelayanan profesional.

                </p>

            </div>

            {{-- Menu --}}
            <div>

                <h3 class="text-xl font-bold mb-6">

                    Menu

                </h3>

                <ul class="space-y-4 text-blue-100">

                    <li>
                        <a href="/" class="hover:text-white transition">
                            Beranda
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('products.index') }}" class="hover:text-white transition">
                            Produk
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('custom.index') }}" class="hover:text-white transition">
                            Pesanan Custom
                        </a>
                    </li>

                </ul>

            </div>

            {{-- Kontak --}}
            <div>

                <h3 class="text-xl font-bold mb-6">

                    Hubungi Kami

                </h3>

                <div class="space-y-4 text-blue-100">

                    <p class="flex gap-3">

                        <i class="fa-solid fa-location-dot mt-1"></i>

                        <span>
                            Jl. Pramuka No.88
                            Bengkalis, Riau
                        </span>

                    </p>

                    <p class="flex gap-3">

                        <i class="fa-solid fa-phone mt-1"></i>

                        <span>
                            +62 812-3456-7890
                        </span>

                    </p>

                    <p class="flex gap-3">

                        <i class="fa-solid fa-envelope mt-1"></i>

                        <span>
                            info@beningart.id
                        </span>

                    </p>

                </div>

            </div>

            {{-- Jam --}}
            <div>

                <h3 class="text-xl font-bold mb-6">

                    Jam Operasional

                </h3>

                <div class="space-y-5 text-blue-100">

                    <div>

                        <p class="font-semibold">

                            Senin - Jumat

                        </p>

                        <p>

                            08.00 - 17.00 WIB

                        </p>

                    </div>

                    <div>

                        <p class="font-semibold">

                            Sabtu

                        </p>

                        <p>

                            08.00 - 15.00 WIB

                        </p>

                    </div>

                </div>

            </div>

        </div>


        {{-- Garis --}}
        <hr class="border-blue-700 my-10">


        {{-- Social --}}
        <div class="text-center">

            <h3 class="text-2xl font-bold mb-8">

                Ikuti Kami

            </h3>

            <div class="flex flex-wrap justify-center gap-12">

                <a
                    href="https://facebook.com"
                    target="_blank"
                    class="flex items-center gap-4 hover:text-blue-200 transition">

                    <i class="fab fa-facebook-f text-3xl"></i>

                    <div class="text-left">

                        <p class="font-semibold">

                            Facebook

                        </p>

                        <p class="text-sm text-blue-100">

                            Bening'Art Official

                        </p>

                    </div>

                </a>


                <a
                    href="https://instagram.com"
                    target="_blank"
                    class="flex items-center gap-4 hover:text-pink-200 transition">

                    <i class="fab fa-instagram text-3xl"></i>

                    <div class="text-left">

                        <p class="font-semibold">

                            Instagram

                        </p>

                        <p class="text-sm text-blue-100">

                            @beningart.official

                        </p>

                    </div>

                </a>


                <a
                    href="https://wa.me/6281234567890"
                    target="_blank"
                    class="flex items-center gap-4 hover:text-green-300 transition">

                    <i class="fab fa-whatsapp text-3xl"></i>

                    <div class="text-left">

                        <p class="font-semibold">

                            WhatsApp

                        </p>

                        <p class="text-sm text-blue-100">

                            +62 812-3456-7890

                        </p>

                    </div>

                </a>

            </div>

        </div>


        {{-- Copyright --}}
        <div class="border-t border-blue-700 mt-12 pt-6">

            <p class="text-center text-blue-100 text-sm">

                © {{ date('Y') }} Bening'Art. All Rights Reserved.

            </p>

        </div>

    </div>

</footer>