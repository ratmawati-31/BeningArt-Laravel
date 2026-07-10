@extends('user.layouts.app')

@section('title','Pesanan Custom')

@section('content')

<section class="bg-slate-50 py-16">

<div class="max-w-5xl mx-auto px-6">

    <div class="text-center mb-12">

        <p class="text-blue-700 font-semibold">
            Bening'Art
        </p>

        <h1 class="text-5xl font-bold mt-3">
            Pesanan Custom
        </h1>

        <p class="text-slate-500 mt-4">
            Sesuaikan ukuran kaca atau aluminium sesuai kebutuhan Anda.
        </p>

    </div>

    <form action="{{ route('custom.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="bg-white rounded-3xl shadow-lg p-10 space-y-8">

        @csrf

        <div class="grid md:grid-cols-2 gap-8">

            <div>

                <label class="font-semibold">
                    Jenis Kaca
                </label>

                <select
                    name="jenis_kaca"
                    class="w-full mt-2 rounded-xl border border-slate-300 p-3">

                    <option>Tempered</option>
                    <option>Laminated</option>
                    <option>Frosted</option>
                    <option>Tinted</option>
                    <option>One Way</option>
                    <option>Cermin</option>

                </select>

            </div>

            <div>

                <label class="font-semibold">
                    Jenis Aluminium
                </label>

                <input
                    type="text"
                    name="jenis_aluminium"
                    placeholder="Misal YKK, Alexindo"
                    class="w-full mt-2 rounded-xl border border-slate-300 p-3">

            </div>

        </div>

        <div class="grid md:grid-cols-3 gap-8">

            <div>

                <label class="font-semibold">
                    Panjang (cm)
                </label>

                <input
                    type="number"
                    name="panjang"
                    class="w-full mt-2 rounded-xl border border-slate-300 p-3">

            </div>

            <div>

                <label class="font-semibold">
                    Lebar (cm)
                </label>

                <input
                    type="number"
                    name="lebar"
                    class="w-full mt-2 rounded-xl border border-slate-300 p-3">

            </div>

            <div>

                <label class="font-semibold">
                    Ketebalan
                </label>

                <select
                    name="ketebalan"
                    class="w-full mt-2 rounded-xl border border-slate-300 p-3">

                    <option>5 mm</option>
                    <option>6 mm</option>
                    <option>8 mm</option>
                    <option>10 mm</option>
                    <option>12 mm</option>

                </select>

            </div>

        </div>

        <div>

            <label class="font-semibold">

                Warna

            </label>

            <input
                type="text"
                name="warna"
                placeholder="Contoh : Clear, Grey, Bronze"
                class="w-full mt-2 rounded-xl border border-slate-300 p-3">

        </div>

        <div>

            <label class="font-semibold">

                Upload Gambar Desain

            </label>

            <input
                type="file"
                name="gambar_desain"
                class="w-full mt-2 border rounded-xl p-3">

            <p class="text-sm text-slate-500 mt-2">

                Upload gambar referensi jika ada.

            </p>

        </div>

        <div>

            <label class="font-semibold">

                Catatan Tambahan

            </label>

            <textarea
                name="catatan"
                rows="5"
                class="w-full mt-2 rounded-xl border border-slate-300 p-3"
                placeholder="Tuliskan kebutuhan Anda..."></textarea>

        </div>

        <button
            class="w-full bg-[#0B3A75] hover:bg-blue-800 text-white py-4 rounded-xl font-semibold text-lg">

            Kirim Pesanan Custom

        </button>

    </form>

</div>

</section>

@endsection