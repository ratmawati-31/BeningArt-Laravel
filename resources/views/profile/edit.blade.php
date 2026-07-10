@extends('user.layouts.app')

@section('title', 'Profil Saya')

@section('content')
<section class="bg-slate-50 py-16 min-h-screen">
    <div class="max-w-7xl mx-auto px-6">
        
        <div class="mb-10 text-center md:text-left">
            <h1 class="text-3xl font-bold text-slate-800">Profil Saya</h1>
            <p class="text-slate-500 mt-2">Kelola informasi pribadi dan pengaturan akun Anda.</p>
        </div>

        @if(session('status') === 'profile-updated')
        <div class="bg-green-100 border border-green-200 text-green-700 px-6 py-4 rounded-xl mb-8 flex items-center gap-3">
            <i class="fas fa-check-circle text-xl"></i>
            <p>Profil berhasil diperbarui.</p>
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Left: Profile Info -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-3xl border shadow-sm p-8 text-center sticky top-28">
                    
                    <div class="relative inline-block mb-6">
                        @if($user->foto_profil)
                            <img src="{{ asset('storage/'.$user->foto_profil) }}" class="w-32 h-32 rounded-full object-cover border-4 border-slate-50 shadow-md">
                        @else
                            <div class="w-32 h-32 rounded-full bg-[#0B3A75] text-white flex items-center justify-center text-5xl font-bold border-4 border-slate-50 shadow-md mx-auto">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                        @endif
                    </div>

                    <h2 class="text-2xl font-bold text-slate-800">{{ $user->name }}</h2>
                    <p class="text-slate-500 mt-1">{{ $user->email }}</p>

                    <div class="mt-8 text-left space-y-4 text-sm">
                        <div class="flex items-center gap-4 py-3 border-b border-slate-100">
                            <div class="w-10 h-10 rounded-full bg-blue-50 text-blue-700 flex items-center justify-center shrink-0">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div>
                                <p class="text-slate-500 text-xs font-medium uppercase tracking-wider mb-0.5">Nomor HP</p>
                                <p class="font-semibold text-slate-800">{{ $user->no_hp ?: '-' }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4 py-3 border-b border-slate-100">
                            <div class="w-10 h-10 rounded-full bg-blue-50 text-blue-700 flex items-center justify-center shrink-0">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <p class="text-slate-500 text-xs font-medium uppercase tracking-wider mb-0.5">Alamat</p>
                                <p class="font-semibold text-slate-800">{{ $user->alamat ?: '-' }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4 py-3">
                            <div class="w-10 h-10 rounded-full bg-blue-50 text-blue-700 flex items-center justify-center shrink-0">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                            <div>
                                <p class="text-slate-500 text-xs font-medium uppercase tracking-wider mb-0.5">Tanggal Bergabung</p>
                                <p class="font-semibold text-slate-800">{{ $user->created_at ? $user->created_at->format('d M Y') : '-' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Edit Form -->
            <div class="lg:col-span-2 space-y-8">
                
                <div class="bg-white rounded-3xl border shadow-sm p-8 md:p-10">
                    <h3 class="text-xl font-bold text-slate-800 mb-6">Edit Informasi Profil</h3>
                    
                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('patch')

                        <div class="mb-8">
                            <label class="block text-sm font-medium text-slate-700 mb-2">Foto Profil (Opsional)</label>
                            <input type="file" name="foto_profil" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-6 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition border border-slate-200 rounded-full cursor-pointer focus:outline-none">
                            @error('foto_profil')
                                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Nama Lengkap</label>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#0B3A75]">
                                @error('name')
                                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Email</label>
                                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#0B3A75]">
                                @error('email')
                                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-6">
                            <label class="block text-sm font-medium text-slate-700 mb-2">Nomor Handphone</label>
                            <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#0B3A75]" placeholder="Contoh: 081234567890">
                            @error('no_hp')
                                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-8">
                            <label class="block text-sm font-medium text-slate-700 mb-2">Alamat Lengkap</label>
                            <textarea name="alamat" rows="4" class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#0B3A75]">{{ old('alamat', $user->alamat) }}</textarea>
                            @error('alamat')
                                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="bg-[#0B3A75] hover:bg-blue-800 text-white font-semibold px-8 py-3 rounded-xl transition shadow-sm">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Update Password section could go here if needed, but the requirement only specified Profile Info. If user wants to keep the old password update, we can add it, or we can just leave it out if they only care about these fields. I'll include the password section just in case, styling it similarly. -->
                <div class="bg-white rounded-3xl border shadow-sm p-8 md:p-10">
                    <h3 class="text-xl font-bold text-slate-800 mb-6">Ubah Password</h3>
                    
                    <form method="post" action="{{ route('password.update') }}">
                        @csrf
                        @method('put')

                        <div class="mb-6">
                            <label class="block text-sm font-medium text-slate-700 mb-2">Password Saat Ini</label>
                            <input type="password" name="current_password" required class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#0B3A75]">
                            @error('current_password', 'updatePassword')
                                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Password Baru</label>
                                <input type="password" name="password" required class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#0B3A75]">
                                @error('password', 'updatePassword')
                                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Konfirmasi Password Baru</label>
                                <input type="password" name="password_confirmation" required class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#0B3A75]">
                                @error('password_confirmation', 'updatePassword')
                                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="flex items-center gap-4 justify-end">
                            @if (session('status') === 'password-updated')
                                <p class="text-sm text-green-600 font-medium">Password berhasil diubah.</p>
                            @endif
                            <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white font-semibold px-8 py-3 rounded-xl transition shadow-sm">
                                Ubah Password
                            </button>
                        </div>
                    </form>
                </div>

            </div>

        </div>
    </div>
</section>
@endsection
