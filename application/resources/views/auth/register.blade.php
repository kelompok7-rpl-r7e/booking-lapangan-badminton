@extends('layouts.auth')

@section('title', 'Daftar')

@section('hero-title')
    Mulai booking dalam<br>hitungan menit.
@endsection

@section('hero-subtitle')
    Buat akun pelanggan untuk memesan lapangan dan memantau riwayat.
@endsection

@section('form-content')
    <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight mb-8">Daftar</h2>

    <form method="POST" action="{{ route('register.post') }}" class="space-y-5">
        @csrf

        <!-- Nama Lengkap Field -->
        <div>
            <label for="nama" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nama lengkap</label>
            <input 
                type="text" 
                id="nama" 
                name="nama" 
                value="{{ old('nama') }}" 
                placeholder="Nama lengkap" 
                required 
                autofocus
                class="w-full px-4 py-3 rounded-xl border @error('nama') border-rose-300 ring-2 ring-rose-100 @else border-slate-200 focus:border-brand-600 focus:ring-4 focus:ring-brand-500/10 @enderror text-slate-900 placeholder:text-slate-400 text-sm font-medium outline-none transition"
            >
            @error('nama')
                <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email Field -->
        <div>
            <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Email</label>
            <input 
                type="email" 
                id="email" 
                name="email" 
                value="{{ old('email') }}" 
                placeholder="nama@email.com" 
                required 
                class="w-full px-4 py-3 rounded-xl border @error('email') border-rose-300 ring-2 ring-rose-100 @else border-slate-200 focus:border-brand-600 focus:ring-4 focus:ring-brand-500/10 @enderror text-slate-900 placeholder:text-slate-400 text-sm font-medium outline-none transition"
            >
            @error('email')
                <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password Field -->
        <div>
            <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Password</label>
            <input 
                type="password" 
                id="password" 
                name="password" 
                placeholder="Password" 
                required
                class="w-full px-4 py-3 rounded-xl border @error('password') border-rose-300 ring-2 ring-rose-100 @else border-slate-200 focus:border-brand-600 focus:ring-4 focus:ring-brand-500/10 @enderror text-slate-900 placeholder:text-slate-400 text-sm font-medium outline-none transition"
            >
            @error('password')
                <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <!-- Submit Button -->
        <button 
            type="submit" 
            class="w-full py-3.5 px-4 rounded-xl bg-brand-600 hover:bg-brand-700 active:scale-[0.99] text-white font-bold text-sm shadow-lg shadow-brand-600/30 transition duration-150"
        >
            Buat Akun
        </button>
    </form>

    <div class="mt-8 text-center text-xs text-slate-500 font-medium">
        Sudah punya akun? 
        <a href="{{ route('login') }}" class="font-bold text-brand-600 hover:text-brand-700 hover:underline">
            Masuk
        </a>
    </div>
@endsection