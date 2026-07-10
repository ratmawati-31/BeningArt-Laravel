@extends('user.layouts.app')

@section('title', 'Kontak Kami')

@section('content')
<section class="bg-slate-50 py-16">
    <div class="max-w-7xl mx-auto px-6">
        
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-slate-800 mb-4">Hubungi Kami</h1>
            <p class="text-slate-500 text-lg">Punya pertanyaan atau ingin berkonsultasi? Jangan ragu untuk menghubungi kami.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            <!-- Info Kontak -->
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white p-6 rounded-2xl shadow-sm border flex items-start gap-4">
                    <div class="w-12 h-12 bg-blue-100 text-blue-700 rounded-full flex items-center justify-center text-xl shrink-0">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-lg mb-1">Alamat</h4>
                        <p class="text-slate-600">Jl. Raya Bengkalis No.123,<br>Bengkalis, Riau, Indonesia</p>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border flex items-start gap-4">
                    <div class="w-12 h-12 bg-green-100 text-green-700 rounded-full flex items-center justify-center text-xl shrink-0">
                        <i class="fab fa-whatsapp"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-lg mb-1">WhatsApp</h4>
                        <p class="text-slate-600">0812-3456-7890</p>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border flex items-start gap-4">
                    <div class="w-12 h-12 bg-red-100 text-red-700 rounded-full flex items-center justify-center text-xl shrink-0">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-lg mb-1">Email</h4>
                        <p class="text-slate-600">info@beningart.com</p>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border flex items-start gap-4">
                    <div class="w-12 h-12 bg-amber-100 text-amber-700 rounded-full flex items-center justify-center text-xl shrink-0">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-lg mb-1">Jam Operasional</h4>
                        <p class="text-slate-600">Senin - Sabtu: 08:00 - 17:00<br>Minggu: Tutup</p>
                    </div>
                </div>
            </div>

            <!-- Form & Maps -->
            <div class="lg:col-span-2 space-y-10">
                <!-- Maps -->
                <div class="bg-white rounded-3xl shadow-sm border overflow-hidden h-[300px]">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d127672.75772097966!2d102.04351654157149!3d1.4727142512683832!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31d15fc81977717b%3A0xc66dfebf66bb4a95!2sBengkalis%2C%20Bengkalis%20Regency%2C%20Riau!5e0!3m2!1sen!2sid!4v1700000000000!5m2!1sen!2sid" 
                        width="100%" 
                        height="100%" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>

                <!-- Form Dummy -->
                <div class="bg-white p-8 rounded-3xl shadow-sm border">
                    <h3 class="text-2xl font-bold mb-6">Tinggalkan Pesan</h3>
                    <form action="#" method="GET" x-data="{ sent: false }" @submit.prevent="sent = true; $el.reset()">
                        
                        <div x-show="sent" class="bg-green-100 text-green-700 p-4 rounded-xl mb-6 flex items-center gap-3">
                            <i class="fas fa-check-circle text-xl"></i>
                            <p>Pesan Anda telah berhasil dikirim! Kami akan membalas segera.</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Nama Lengkap</label>
                                <input type="text" required class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-700">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Email</label>
                                <input type="email" required class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-700">
                            </div>
                        </div>
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-slate-700 mb-2">Subjek</label>
                            <input type="text" required class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-700">
                        </div>
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-slate-700 mb-2">Pesan</label>
                            <textarea rows="4" required class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-700"></textarea>
                        </div>
                        <button type="submit" class="w-full bg-[#0B3A75] text-white font-semibold py-4 rounded-xl hover:bg-blue-800 transition">
                            Kirim Pesan
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection
