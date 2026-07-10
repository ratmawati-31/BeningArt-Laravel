@extends('user.layouts.app')

@section('title','Checkout')

@section('content')

<section class="bg-slate-50 py-16">

<div class="max-w-6xl mx-auto px-6">

<h1 class="text-4xl font-bold mb-8">

Checkout

</h1>

<form action="{{ route('checkout.store') }}" method="POST">

@csrf

<div class="bg-white rounded-3xl shadow-lg overflow-hidden">

<div class="p-8">

<h2 class="text-2xl font-bold mb-8">

Informasi Penerima

</h2>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

<div>

<label class="font-medium">

Nama Lengkap

</label>

<input
type="text"
name="nama_penerima"
value="{{ old('nama_penerima', auth()->user()->name ?? '') }}"
class="w-full mt-2 rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-700 outline-none">

</div>

<div>

<label class="font-medium">

Email

</label>

<input
type="email"
name="email"
value="{{ old('email', auth()->user()->email ?? '') }}"
class="w-full mt-2 rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-700 outline-none">

</div>

<div>

<label class="font-medium">

Nomor HP

</label>

<input
type="text"
name="no_hp"
value="{{ old('no_hp') }}"
class="w-full mt-2 rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-700 outline-none">

</div>

<div>

<label class="font-medium">

Kota

</label>

<input
type="text"
name="kota"
value="{{ old('kota') }}"
class="w-full mt-2 rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-700 outline-none">

</div>

<div>

<label class="font-medium">

Provinsi

</label>

<input
type="text"
name="provinsi"
value="{{ old('provinsi') }}"
class="w-full mt-2 rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-700 outline-none">

</div>

<div>

<label class="font-medium">

Kode Pos

</label>

<input
type="text"
name="kode_pos"
value="{{ old('kode_pos') }}"
class="w-full mt-2 rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-700 outline-none">

</div>

</div>

<div class="mt-6">

<label class="font-medium">

Alamat Lengkap

</label>

<textarea
name="alamat"
rows="4"
class="w-full mt-2 rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-700 outline-none">{{ old('alamat') }}</textarea>

</div>

<div class="mt-6">

<label class="font-medium">

Catatan Pesanan (Opsional)

</label>

<textarea
name="catatan"
rows="3"
class="w-full mt-2 rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-700 outline-none">{{ old('catatan') }}</textarea>

</div>

<div class="mt-8">

<h2 class="text-2xl font-bold mb-5">

Metode Pembayaran

</h2>

<div class="grid md:grid-cols-3 gap-4">

<label class="border rounded-xl p-5 cursor-pointer hover:border-blue-700">

<input
type="radio"
name="metode_pembayaran"
value="Transfer Bank"
checked>

<span class="ml-2">

🏦 Transfer Bank

</span>

</label>

<label class="border rounded-xl p-5 cursor-pointer hover:border-blue-700">

<input
type="radio"
name="metode_pembayaran"
value="QRIS">

<span class="ml-2">

📱 QRIS

</span>

</label>

<label class="border rounded-xl p-5 cursor-pointer hover:border-blue-700">

<input
type="radio"
name="metode_pembayaran"
value="COD">

<span class="ml-2">

💵 COD

</span>

</label>

</div>

</div>

<div class="border-t mt-10 pt-8">

<h2 class="text-2xl font-bold mb-6">

Ringkasan Pesanan

</h2>

@php

$total = 0;

@endphp

@foreach($cart as $item)

@php

$subtotal = $item['harga'] * $item['qty'];

$total += $subtotal;

@endphp

<div class="flex justify-between py-3">

<div>

<p class="font-semibold">

{{ $item['nama_produk'] }}

</p>

<p class="text-sm text-slate-500">

{{ $item['qty'] }} x Rp {{ number_format($item['harga'],0,',','.') }}

</p>

</div>

<div class="font-semibold">

Rp {{ number_format($subtotal,0,',','.') }}

</div>

</div>

@endforeach

<hr class="my-6">

<div class="space-y-4">

    <div class="flex justify-between">

        <span class="text-slate-600">

            Jumlah Produk

        </span>

        <span>

            {{ count($cart) }}

        </span>

    </div>

    <div class="flex justify-between">

        <span class="text-slate-600">

            Subtotal

        </span>

        <span>

            Rp {{ number_format($total,0,',','.') }}

        </span>

    </div>

    <div class="flex justify-between">

        <span class="text-slate-600">

            Ongkos Kirim

        </span>

        <span class="text-green-600 font-semibold">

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

<div class="mt-10 flex flex-col sm:flex-row gap-4">

    <a
        href="{{ route('cart.index') }}"
        class="w-full sm:w-auto flex-1 border border-slate-300 rounded-xl py-4 text-center hover:bg-slate-100 transition">

        ← Kembali ke Keranjang

    </a>

    <button
        type="submit"
        class="w-full sm:w-auto flex-1 bg-[#0B3A75] text-white rounded-xl py-4 hover:bg-blue-800 transition">

        🛍 Buat Pesanan

    </button>

</div>

</div>

</div>

</form>

</div>

</section>

@endsection