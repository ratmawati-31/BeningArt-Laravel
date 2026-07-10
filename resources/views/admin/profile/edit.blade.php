@extends('layouts.admin')

@section('title', 'Edit Profil Administrator')

@section('content')

<div class="max-w-3xl mx-auto">

    <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100">

        <h2 class="text-xl font-bold text-slate-800 mb-6 border-b pb-4">Form Edit Profil</h2>

        @if($errors->any())
            <div class="bg-red-50 text-red-600 p-4 rounded-lg mb-6 text-sm">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Foto Profil -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Foto Profil (Opsional)</label>
                <div class="flex items-center gap-6">
                    <div class="flex-shrink-0">
                        @if($user->foto_profil)
                            <img src="{{ asset('storage/' . $user->foto_profil) }}" alt="Foto Profil" class="w-20 h-20 rounded-full object-cover border border-slate-200">
                        @else
                            <div class="w-20 h-20 rounded-full bg-slate-100 flex items-center justify-center border border-slate-200">
                                <span class="text-2xl text-slate-400 font-bold">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                            </div>
                        @endif
                    </div>
                    <input type="file" name="foto_profil" accept="image/*" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                </div>
            </div>

            <hr class="border-slate-100">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nama -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm">
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm">
                </div>

                <!-- Nomor HP -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Nomor HP</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm">
                </div>
            </div>

            <!-- Alamat -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Alamat Lengkap</label>
                <textarea name="alamat" rows="4" class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm">{{ old('alamat', $user->alamat) }}</textarea>
            </div>

            <!-- Buttons -->
            <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100">
                <a href="{{ route('admin.profile') }}" class="px-5 py-2.5 rounded-lg text-slate-700 bg-slate-100 hover:bg-slate-200 transition font-medium">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 rounded-lg text-white bg-blue-600 hover:bg-blue-700 transition font-medium">
                    Simpan Perubahan
                </button>
            </div>
        </form>

    </div>

</div>

@endsection
