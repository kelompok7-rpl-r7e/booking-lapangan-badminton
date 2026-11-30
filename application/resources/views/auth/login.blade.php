@extends('layouts.auth')

@section('title', 'Masuk')

@section('hero-title')
    Booking lapangan<br>badminton, tanpa ribet.
@endsection

@section('hero-subtitle')
    Cek jadwal kosong, pilih jam, bayar online. Semua dalam satu tempat.
@endsection

@section('form-content')
    <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight mb-8">Masuk</h2>

    <form method="POST" action="{{ route('login.post') }}" class="space-y-5">
        @csrf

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
                autofocus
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
            Masuk
        </button>
    </form>

    <div class="mt-8 text-center text-xs text-slate-500 font-medium">
        Belum punya akun? 
        <a href="{{ route('register') }}" class="font-bold text-brand-600 hover:text-brand-700 hover:underline">
            Daftar
        </a>
    </div>

    <!-- Quick Demo Accounts (Helper for Evaluators) -->
    <div class="mt-8 pt-6 border-t border-slate-100 text-[11px] text-slate-500 space-y-1 bg-slate-50 p-3.5 rounded-xl border border-slate-200">
        <div class="font-bold text-slate-700 mb-1">Akun Siap Uji (Password: password123)</div>
        <div>• <strong>Admin</strong>: admin@example.com</div>
        <div>• <strong>Pengelola</strong>: pengelola@example.com</div>
        <div>• <strong>Pelanggan</strong>: pelanggan@example.com</div>
    </div>
@endsection
