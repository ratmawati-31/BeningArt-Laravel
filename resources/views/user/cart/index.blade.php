@extends('user.layouts.app')

@section('title','Keranjang')

@section('content')

<section class="bg-slate-50 py-16">

<div class="max-w-6xl mx-auto px-6">

<h1 class="text-4xl font-bold mb-8">
    Keranjang Belanja
</h1>

@if(count($cart))

@php
$total = 0;
@endphp

<div class="bg-white rounded-3xl shadow-lg overflow-hidden">

@foreach($cart as $item)

@php
$subtotal = $item['harga'] * $item['qty'];
$total += $subtotal;
@endphp

<div class="p-8">

<div class="flex flex-col md:flex-row gap-8">

<div class="w-full md:w-56 flex-shrink-0">

<img
src="{{ asset('storage/'.$item['gambar']) }}"
class="w-full h-52 rounded-2xl object-cover">

</div>

<div class="flex-1">

<h2 class="text-2xl font-bold">

{{ $item['nama_produk'] }}

</h2>

<p class="text-blue-700 font-semibold mt-2">

Rp {{ number_format($item['harga'],0,',','.') }}

</p>

<div class="mt-6 flex flex-wrap items-center gap-6">

<div>

<p class="text-sm text-slate-500">

Jumlah

</p>

<div class="flex items-center gap-3 mt-2">

<form
action="{{ route('cart.decrease',$item['id']) }}"
method="POST">

@csrf
@method('PATCH')

<button
class="w-10 h-10 rounded-lg bg-slate-200 hover:bg-slate-300 text-xl">

-

</button>

</form>

<span class="text-xl font-bold w-8 text-center">

{{ $item['qty'] }}

</span>

<form
action="{{ route('cart.increase',$item['id']) }}"
method="POST">

@csrf
@method('PATCH')

<button
class="w-10 h-10 rounded-lg bg-blue-700 text-white hover:bg-blue-800 text-xl">

+

</button>

</form>

</div>

</div>

<div>

<p class="text-sm text-slate-500">

Subtotal

</p>

<p class="font-bold text-xl mt-2">

Rp {{ number_format($subtotal,0,',','.') }}

</p>

</div>

<div class="md:ml-auto">

<form
action="{{ route('cart.destroy',$item['id']) }}"
method="POST">

@csrf
@method('DELETE')

<button
class="text-red-600 hover:text-red-800 font-semibold mt-7">

🗑 Hapus

</button>

</form>

</div>

</div>

</div>

</div>

@if(!$loop->last)

<hr>

@endif

@endforeach

<div class="border-t border-slate-200"></div>

<div class="p-8">

    <h2 class="text-2xl font-bold mb-6">

        Ringkasan Belanja

    </h2>

    <div class="space-y-4">

        <div class="flex justify-between">

            <span class="text-slate-600">

                Jumlah Produk

            </span>

            <span class="font-semibold">

                {{ count($cart) }}

            </span>

        </div>

        <div class="flex justify-between">

            <span class="text-slate-600">

                Subtotal

            </span>

            <span class="font-semibold">

                Rp {{ number_format($total,0,',','.') }}

            </span>

        </div>

        <div class="flex justify-between">

            <span class="text-slate-600">

                Ongkir

            </span>

            <span class="font-semibold text-green-600">

                Gratis

            </span>

        </div>

        <hr>

        <div class="flex justify-between text-3xl font-bold">

            <span>Total</span>

            <span class="text-blue-700">

                Rp {{ number_format($total,0,',','.') }}

            </span>

        </div>

    </div>

    <div class="flex flex-col md:flex-row gap-4 mt-8">

        <a
            href="{{ route('products.index') }}"
            class="flex-1 border border-slate-300 rounded-xl py-4 text-center hover:bg-slate-100 transition">

            ← Lanjut Belanja

        </a>

        <a
            href="{{ route('checkout.index') }}"
            class="flex-1 bg-[#0B3A75] text-white rounded-xl py-4 text-center hover:bg-blue-800 transition">

            Checkout →

        </a>

    </div>

</div>

</div>

@else

<div class="bg-white rounded-3xl shadow p-16 text-center">

    <div class="text-7xl">

        🛒

    </div>

    <h2 class="text-3xl font-bold mt-6">

        Keranjang Masih Kosong

    </h2>

    <p class="text-slate-500 mt-3">

        Yuk pilih produk favoritmu.

    </p>

    <a
        href="{{ route('products.index') }}"
        class="inline-block mt-8 bg-[#0B3A75] text-white px-8 py-4 rounded-xl hover:bg-blue-800 transition">

        Belanja Sekarang

    </a>

</div>

@endif

</div>

</section>

@endsection