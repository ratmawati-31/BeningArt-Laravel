@extends('user.layouts.app')

@section('title', 'Tentang Kami')

@section('content')
<section class="bg-slate-50 py-16">
    <div class="max-w-7xl mx-auto px-6">
        
        <div class="bg-white rounded-3xl shadow-sm border p-10 md:p-16 mb-12 flex flex-col md:flex-row items-center gap-12">
            <div class="w-full md:w-1/2 flex justify-center">
                <img src="{{ asset('images/logo_beningart.png') }}" alt="Bening'Art Logo" class="w-2/3 object-contain">
            </div>
            <div class="w-full md:w-1/2">
                <h1 class="text-4xl font-bold text-slate-800 mb-6">Mengenal Bening'Art</h1>
                <p class="text-slate-600 text-lg leading-relaxed mb-4">
                    Bening'Art adalah penyedia solusi kaca dan aluminium terkemuka. Kami berkomitmen untuk menghadirkan kualitas terbaik untuk setiap kebutuhan residensial maupun komersial Anda. Dengan pengalaman bertahun-tahun, kami telah dipercaya oleh berbagai pelanggan untuk menyelesaikan proyek dengan presisi dan nilai estetika yang tinggi.
                </p>
                <p class="text-slate-600 text-lg leading-relaxed">
                    Setiap produk yang kami tawarkan diproses dengan material pilihan, memastikan daya tahan yang optimal dan desain yang menawan untuk ruang Anda.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
            <div class="bg-white p-10 rounded-3xl shadow-sm border">
                <div class="w-14 h-14 bg-blue-100 text-blue-700 flex items-center justify-center rounded-2xl text-2xl mb-6">
                    <i class="fas fa-eye"></i>
                </div>
                <h3 class="text-2xl font-bold mb-4">Visi Kami</h3>
                <p class="text-slate-600 leading-relaxed">
                    Menjadi perusahaan penyedia kaca dan aluminium nomor satu di Indonesia yang mengedepankan kualitas, inovasi, dan kepuasan pelanggan dalam setiap karya.
                </p>
            </div>
            <div class="bg-white p-10 rounded-3xl shadow-sm border">
                <div class="w-14 h-14 bg-blue-100 text-blue-700 flex items-center justify-center rounded-2xl text-2xl mb-6">
                    <i class="fas fa-bullseye"></i>
                </div>
                <h3 class="text-2xl font-bold mb-4">Misi Kami</h3>
                <ul class="text-slate-600 leading-relaxed space-y-3">
                    <li class="flex items-start gap-3"><i class="fas fa-check text-green-500 mt-1"></i> Menyediakan produk kaca dan aluminium dengan standar kualitas terbaik.</li>
                    <li class="flex items-start gap-3"><i class="fas fa-check text-green-500 mt-1"></i> Memberikan pelayanan profesional yang cepat dan tanggap.</li>
                    <li class="flex items-start gap-3"><i class="fas fa-check text-green-500 mt-1"></i> Berinovasi mengikuti perkembangan desain interior dan eksterior.</li>
                </ul>
            </div>
        </div>

        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold mb-10">Kenapa Memilih Bening'Art?</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-3xl border shadow-sm hover:shadow-md transition">
                    <i class="fas fa-medal text-4xl text-blue-700 mb-4"></i>
                    <h4 class="text-xl font-bold mb-2">Kualitas Premium</h4>
                    <p class="text-slate-500">Material kaca dan aluminium terbaik yang tahan lama dan berkualitas tinggi.</p>
                </div>
                <div class="bg-white p-8 rounded-3xl border shadow-sm hover:shadow-md transition">
                    <i class="fas fa-tools text-4xl text-blue-700 mb-4"></i>
                    <h4 class="text-xl font-bold mb-2">Presisi Tinggi</h4>
                    <p class="text-slate-500">Pengerjaan dengan perhitungan presisi oleh tenaga ahli profesional.</p>
                </div>
                <div class="bg-white p-8 rounded-3xl border shadow-sm hover:shadow-md transition">
                    <i class="fas fa-headset text-4xl text-blue-700 mb-4"></i>
                    <h4 class="text-xl font-bold mb-2">Layanan Terbaik</h4>
                    <p class="text-slate-500">Kami siap memberikan konsultasi dan layanan pelanggan yang cepat tanggap.</p>
                </div>
            </div>
        </div>

        <div class="bg-[#0B3A75] text-white rounded-3xl p-12 text-center shadow-lg">
            <h2 class="text-3xl font-bold mb-4">Siap Memperindah Ruangan Anda?</h2>
            <p class="text-blue-100 mb-8 max-w-2xl mx-auto">
                Temukan berbagai koleksi produk kaca dan aluminium kami atau pesan custom sesuai kebutuhan Anda.
            </p>
            <a href="{{ route('products.index') }}" class="inline-block bg-white text-blue-800 font-semibold px-8 py-4 rounded-xl hover:bg-blue-50 transition shadow-md">
                Jelajahi Produk Kami
            </a>
        </div>

    </div>
</section>
@endsection
