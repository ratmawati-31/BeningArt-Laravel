@extends('user.layouts.app')

@section('title','Beri Ulasan')

@section('content')

<section class="bg-slate-50 py-16">

    <div class="max-w-4xl mx-auto px-6">

        <div class="flex items-center mb-8 gap-4">
            <a href="{{ route('user.orders.show', $orderDetail->order_id) }}" class="border px-4 py-2 rounded-lg hover:bg-slate-100">
                ← Kembali
            </a>
            <h1 class="text-3xl font-bold">
                Beri Ulasan Produk
            </h1>
        </div>

        <div class="bg-white rounded-3xl shadow-sm p-8">
            <div class="flex gap-6 items-center border-b pb-6 mb-6">
                <img src="{{ asset('storage/'.$orderDetail->product->gambar) }}" class="w-24 h-24 rounded-xl object-cover">
                <div>
                    <h3 class="font-bold text-xl">{{ $orderDetail->product->nama_produk }}</h3>
                    <p class="text-slate-500 mt-1">Order: {{ $orderDetail->order->kode_order }}</p>
                </div>
            </div>

            <form action="{{ route('user.reviews.store', $orderDetail->id) }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-6">
                    <label class="block text-sm font-bold text-slate-700 mb-2">Rating</label>
                    <div class="flex gap-4">
                        @for($i=1; $i<=5; $i++)
                            <label class="cursor-pointer flex flex-col items-center">
                                <input type="radio" name="rating" value="{{ $i }}" class="sr-only peer" required {{ $i == 5 ? 'checked' : '' }}>
                                <div class="w-12 h-12 rounded-full border-2 border-slate-200 flex items-center justify-center text-xl peer-checked:bg-yellow-400 peer-checked:border-yellow-400 peer-checked:text-white transition">
                                    {{ $i }}
                                </div>
                            </label>
                        @endfor
                    </div>
                    @error('rating')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-bold text-slate-700 mb-2">Komentar (Opsional)</label>
                    <textarea name="comment" rows="4" class="w-full border-slate-300 rounded-xl focus:border-blue-500 focus:ring focus:ring-blue-200 p-4" placeholder="Bagaimana kualitas produk ini?">{{ old('comment') }}</textarea>
                    @error('comment')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-8">
                    <label class="block text-sm font-bold text-slate-700 mb-2">Upload Foto (Opsional)</label>
                    <input type="file" name="image" accept="image/*" class="w-full border-slate-300 rounded-xl p-3 border bg-slate-50">
                    <p class="text-xs text-slate-500 mt-2">Format: JPG, PNG. Maksimal 2MB.</p>
                    @error('image')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full bg-blue-600 text-white font-bold py-4 rounded-xl hover:bg-blue-700 transition shadow-md">
                    Kirim Ulasan
                </button>
            </form>
        </div>

    </div>

</section>

@endsection
