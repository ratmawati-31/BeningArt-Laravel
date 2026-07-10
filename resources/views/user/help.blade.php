@extends('user.layouts.app')

@section('title', 'Bantuan & FAQ')

@section('content')
<section class="bg-slate-50 py-16 min-h-screen">
    <div class="max-w-4xl mx-auto px-6">
        
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-slate-800 mb-4">Pusat Bantuan</h1>
            <p class="text-slate-500 text-lg">Temukan jawaban atas pertanyaan yang sering diajukan (FAQ).</p>
        </div>

        <div class="space-y-4" x-data="{ active: null }">
            
            <!-- Item 1 -->
            <div class="bg-white border rounded-2xl shadow-sm overflow-hidden">
                <button @click="active = active === 1 ? null : 1" class="w-full flex justify-between items-center p-6 text-left focus:outline-none hover:bg-slate-50 transition">
                    <span class="font-bold text-lg text-slate-800">Bagaimana cara memesan produk?</span>
                    <i class="fas" :class="active === 1 ? 'fa-chevron-up text-blue-700' : 'fa-chevron-down text-slate-400'"></i>
                </button>
                <div x-show="active === 1" x-collapse x-transition>
                    <div class="p-6 pt-0 text-slate-600 border-t mt-2 text-sm leading-relaxed">
                        <ol class="list-decimal pl-5 space-y-2">
                            <li>Pastikan Anda sudah memiliki akun dan login.</li>
                            <li>Pilih produk yang Anda inginkan dari halaman <strong>Produk</strong>.</li>
                            <li>Klik tombol keranjang atau detail produk, tentukan jumlah, lalu tambahkan ke keranjang.</li>
                            <li>Buka halaman <strong>Keranjang</strong> di ikon navigasi kanan atas.</li>
                            <li>Klik tombol <strong>Checkout</strong>, isi catatan tambahan (jika ada), lalu selesaikan pesanan.</li>
                        </ol>
                    </div>
                </div>
            </div>

            <!-- Item 2 -->
            <div class="bg-white border rounded-2xl shadow-sm overflow-hidden">
                <button @click="active = active === 2 ? null : 2" class="w-full flex justify-between items-center p-6 text-left focus:outline-none hover:bg-slate-50 transition">
                    <span class="font-bold text-lg text-slate-800">Bagaimana cara melakukan pembayaran?</span>
                    <i class="fas" :class="active === 2 ? 'fa-chevron-up text-blue-700' : 'fa-chevron-down text-slate-400'"></i>
                </button>
                <div x-show="active === 2" x-collapse x-transition>
                    <div class="p-6 pt-0 text-slate-600 border-t mt-2 text-sm leading-relaxed">
                        Pembayaran dilakukan secara transfer bank manual. 
                        Setelah pesanan berhasil dibuat, Anda akan diarahkan ke halaman detail pesanan. 
                        Di sana tertera nomor rekening tujuan (BCA / Mandiri / BRI) milik Bening'Art. 
                        Lakukan transfer sesuai dengan total tagihan.
                    </div>
                </div>
            </div>

            <!-- Item 3 -->
            <div class="bg-white border rounded-2xl shadow-sm overflow-hidden">
                <button @click="active = active === 3 ? null : 3" class="w-full flex justify-between items-center p-6 text-left focus:outline-none hover:bg-slate-50 transition">
                    <span class="font-bold text-lg text-slate-800">Bagaimana cara mengunggah bukti transfer?</span>
                    <i class="fas" :class="active === 3 ? 'fa-chevron-up text-blue-700' : 'fa-chevron-down text-slate-400'"></i>
                </button>
                <div x-show="active === 3" x-collapse x-transition>
                    <div class="p-6 pt-0 text-slate-600 border-t mt-2 text-sm leading-relaxed">
                        <ol class="list-decimal pl-5 space-y-2">
                            <li>Buka menu <strong>Pesanan Saya</strong> dari dropdown profil.</li>
                            <li>Pilih pesanan yang berstatus <strong>Menunggu Pembayaran</strong>.</li>
                            <li>Klik tombol <strong>Bayar Sekarang</strong>.</li>
                            <li>Upload foto atau screenshot bukti transfer Anda, lalu klik Kirim.</li>
                            <li>Admin kami akan memverifikasi pembayaran Anda dalam waktu maksimal 1x24 jam.</li>
                        </ol>
                    </div>
                </div>
            </div>

            <!-- Item 4 -->
            <div class="bg-white border rounded-2xl shadow-sm overflow-hidden">
                <button @click="active = active === 4 ? null : 4" class="w-full flex justify-between items-center p-6 text-left focus:outline-none hover:bg-slate-50 transition">
                    <span class="font-bold text-lg text-slate-800">Bagaimana cara melakukan pesanan custom?</span>
                    <i class="fas" :class="active === 4 ? 'fa-chevron-up text-blue-700' : 'fa-chevron-down text-slate-400'"></i>
                </button>
                <div x-show="active === 4" x-collapse x-transition>
                    <div class="p-6 pt-0 text-slate-600 border-t mt-2 text-sm leading-relaxed">
                        <ol class="list-decimal pl-5 space-y-2">
                            <li>Klik menu <strong>Pesanan Custom</strong> di navigasi atas.</li>
                            <li>Klik tombol <strong>Buat Pesanan Custom Baru</strong>.</li>
                            <li>Isi detail pesanan sesuai kebutuhan Anda (jenis pekerjaan, panjang, lebar, catatan).</li>
                            <li>Kirim pesanan. Status awal pesanan adalah <strong>Menunggu Estimasi</strong>.</li>
                            <li>Tunggu Admin memberikan estimasi harga. Setelah estimasi diberikan, Anda bisa menyetujui atau menolaknya.</li>
                        </ol>
                    </div>
                </div>
            </div>

            <!-- Item 5 -->
            <div class="bg-white border rounded-2xl shadow-sm overflow-hidden">
                <button @click="active = active === 5 ? null : 5" class="w-full flex justify-between items-center p-6 text-left focus:outline-none hover:bg-slate-50 transition">
                    <span class="font-bold text-lg text-slate-800">Bagaimana cara melihat status pesanan?</span>
                    <i class="fas" :class="active === 5 ? 'fa-chevron-up text-blue-700' : 'fa-chevron-down text-slate-400'"></i>
                </button>
                <div x-show="active === 5" x-collapse x-transition>
                    <div class="p-6 pt-0 text-slate-600 border-t mt-2 text-sm leading-relaxed">
                        Anda bisa melihat riwayat dan status pesanan melalui menu <strong>Pesanan Saya</strong> (untuk produk reguler) atau <strong>Pesanan Custom</strong> (untuk pesanan custom). Status pesanan akan selalu diperbarui oleh Admin (misalnya: Diproses, Dikirim, Selesai).
                    </div>
                </div>
            </div>

        </div>
        
        <div class="mt-12 text-center">
            <p class="text-slate-600 mb-4">Masih butuh bantuan? Hubungi kami langsung.</p>
            <a href="{{ route('contact.index') }}" class="inline-block bg-[#0B3A75] text-white px-8 py-3 rounded-full hover:bg-blue-800 transition">
                Hubungi Kami
            </a>
        </div>

    </div>
</section>
@endsection
