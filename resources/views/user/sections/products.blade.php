<section class="py-24 bg-slate-50">

    <div class="max-w-7xl mx-auto px-6">

        <!-- Heading -->

        <div class="text-center mb-16">

            <p class="text-blue-700 font-semibold">
                Produk Pilihan
            </p>

            <h2 class="text-5xl font-bold mt-3">

                Produk Unggulan

            </h2>

            <p class="text-slate-500 mt-4">

                Berbagai pilihan kaca dan aluminium berkualitas premium.

            </p>

        </div>

        <!-- Card -->

        <div class="grid lg:grid-cols-4 md:grid-cols-2 gap-8">

            @foreach($products as $product)

            <div
                class="group bg-white rounded-3xl overflow-hidden shadow hover:shadow-2xl duration-300">

                <!-- Gambar -->

                <div class="relative overflow-hidden">

                    <img

                        src="{{ asset('storage/'.$product->gambar) }}"

                        class="h-64 w-full object-cover group-hover:scale-110 duration-500">

                    <!-- Badge -->

                    <span
                        class="absolute top-4 left-4 bg-blue-700 text-white text-xs px-3 py-1 rounded-full">

                        Baru

                    </span>

                </div>

                <!-- Content -->

                <div class="p-6">

                    <p class="text-sm text-blue-700 font-semibold">

                        {{ $product->jenis_kaca }}

                    </p>

                    <h3 class="text-xl font-bold mt-2">

                        {{ $product->nama_produk }}

                    </h3>

                    <p class="text-slate-500 mt-3 line-clamp-2">

                        {{ $product->deskripsi }}

                    </p>

                    <div class="mt-5 flex justify-between text-sm">

                        <span>

                            Ketebalan

                            <strong>

                                {{ $product->ketebalan }} mm

                            </strong>

                        </span>

                        <span>

                            Stok

                            <strong>

                                {{ $product->stok }}

                            </strong>

                        </span>

                    </div>

                    <div 
                        class="mt-6 flex items-center justify-between">
                        <div>

                        <p class="text-sm text-slate-400">

                        Harga

                        </p>

                        <h4 class="text-2xl font-bold text-blue-700 whitespace-nowrap">

                        Rp {{ number_format($product->harga,0,',','.') }}

                        </h4>

                        </div>

                        <a
                            href="{{ route('products.show',$product->slug) }}"
                            class="px-4 py-2 rounded-xl bg-blue-700 text-white hover:bg-blue-800">

                            Detail

                        </a>

                    </div>

                </div>

            </div>

            @endforeach

        </div>

    </div>

</section>