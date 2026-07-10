@extends('layouts.admin')

@section('title', 'Profil Administrator')

@section('content')

<div class="max-w-4xl mx-auto space-y-6">

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <strong class="font-bold">Berhasil!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 relative">
        <div class="flex flex-col md:flex-row items-center gap-8">
            <!-- Foto Profil -->
            <div class="flex-shrink-0">
                @if($user->foto_profil)
                    <img src="{{ asset('storage/' . $user->foto_profil) }}" alt="Foto Profil" class="w-32 h-32 rounded-full object-cover border-4 border-slate-100 shadow-md">
                @else
                    <div class="w-32 h-32 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-5xl font-bold shadow-md">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif
            </div>

            <!-- Info Singkat -->
            <div class="flex-1 text-center md:text-left">
                <h2 class="text-2xl font-bold text-slate-800">{{ $user->name }}</h2>
                <p class="text-slate-500 mt-1">{{ $user->email }}</p>
                <div class="mt-4 inline-flex items-center px-3 py-1 rounded-full bg-blue-50 text-blue-600 text-sm font-semibold">
                    Administrator
                </div>
            </div>

            <!-- Tombol Edit -->
            <div>
                <a href="{{ route('admin.profile.edit') }}" class="px-6 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium shadow-sm inline-block">
                    Edit Profil
                </a>
            </div>
        </div>

        <hr class="my-8 border-slate-100">

        <!-- Detail Informasi -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <p class="text-sm text-slate-400 font-medium mb-1">Nama Lengkap</p>
                <p class="text-slate-800 font-medium">{{ $user->name }}</p>
            </div>
            <div>
                <p class="text-sm text-slate-400 font-medium mb-1">Email</p>
                <p class="text-slate-800 font-medium">{{ $user->email }}</p>
            </div>
            <div>
                <p class="text-sm text-slate-400 font-medium mb-1">Nomor HP</p>
                <p class="text-slate-800 font-medium">{{ $user->no_hp ?? '-' }}</p>
            </div>
            <div>
                <p class="text-sm text-slate-400 font-medium mb-1">Tanggal Bergabung</p>
                <p class="text-slate-800 font-medium">{{ $user->created_at->format('d M Y') }}</p>
            </div>
            <div class="md:col-span-2">
                <p class="text-sm text-slate-400 font-medium mb-1">Alamat Lengkap</p>
                <p class="text-slate-800 font-medium">{{ $user->alamat ?? '-' }}</p>
            </div>
        </div>
    </div>

</div>

@endsection
