@php
$icons = [
    'Aluminium' => '🪟',
    'Kaca' => '🧊',
    'Cermin' => '🪞',
];
@endphp

<section class="py-20 bg-white">

    <div class="max-w-7xl mx-auto px-6">

        <div class="flex justify-between items-center mb-10">

            <div>

                <h2 class="text-4xl font-bold">
                    Kategori Produk
                </h2>

                <p class="text-slate-500 mt-2">
                    Pilih kategori sesuai kebutuhan Anda.
                </p>

            </div>

            <a href="{{ route('products.index') }}"
               class="text-blue-700 font-semibold hover:text-blue-800">

                Lihat Semua →

            </a>

        </div>

        <div class="grid lg:grid-cols-3 md:grid-cols-2 grid-cols-2 gap-6">

            @foreach($categories as $category)

            <a href="{{ route('products.category', $category->id) }}"
               class="group bg-white rounded-3xl border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-300 text-center p-8">

                <div class="text-5xl mb-4">

                    {{ $icons[$category->nama_kategori] ?? '📦' }}

                </div>

                <h3 class="font-semibold text-lg">

                    {{ $category->nama_kategori }}

                </h3>

            </a>

            @endforeach

        </div>

    </div>

</section>