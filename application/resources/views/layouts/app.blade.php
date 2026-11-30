<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Aplikasi Booking Lapangan Badminton</title>

    <!-- Google Fonts: Plus Jakarta Sans (Figma Typography) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS Lokal (dengan fallback CDN) -->
    <script src="{{ asset('js/tailwindcss.js') }}" onerror="this.onerror=null;this.src='https://cdn.tailwindcss.com';"></script>
    <script>
        if (typeof tailwind !== 'undefined') {
            tailwind.config = {
                theme: {
                    extend: {
                        fontFamily: {
                            sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        },
                        colors: {
                            brand: {
                                50: '#EEF2FF',
                                100: '#E0E7FF',
                                200: '#C7D2FE',
                                500: '#6366F1',
                                600: '#4F46E5',
                                700: '#4338CA',
                            }
                        }
                    }
                }
            };
        }
    </script>

    <!-- Alpine.js Lokal (dengan fallback CDN) -->
    <script defer src="{{ asset('js/alpine.min.js') }}" onerror="this.onerror=null;this.src='https://unpkg.com/alpinejs@3.14.8/dist/cdn.min.js';"></script>

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F8FAFC; color: #1E293B; }
        [x-cloak] { display: none !important; }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col antialiased selection:bg-brand-600 selection:text-white"
      x-data="{ sidebarOpen: false, mobileMenuOpen: false }">

    @php
        $authUser = Auth::user();
        $unreadCount = $authUser
            ? \App\Models\Notifikasi::where('id_user', $authUser->id)->where('is_read', false)->count()
            : 0;
        $usesSidebar = $authUser && ($authUser->isAdmin() || $authUser->isPengelola());
    @endphp

    @if($usesSidebar)
        <!-- ===================================================================== -->
        <!-- LAYOUT SIDEBAR UNTUK PENGELOLA (Figma Hal 7-9) & ADMIN (Figma Hal 10-12) -->
        <!-- ===================================================================== -->
        <div class="flex min-h-screen">
            <!-- Mobile Backdrop -->
            <div x-show="sidebarOpen"
                 x-cloak
                 @click="sidebarOpen = false"
                 class="fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-xs lg:hidden"></div>

            <!-- Left Sidebar -->
            <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
                   class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-slate-200 flex flex-col justify-between transition-transform duration-200 ease-in-out lg:static lg:translate-x-0 shrink-0">

                <div>
                    <!-- Sidebar Brand & Role Header (Sesuai Figma Hal 7 & Hal 10) -->
                    <div class="h-16 px-6 flex items-center justify-between border-b border-slate-100">
                        <a href="{{ $authUser->isAdmin() ? route('admin.dashboard') : route('pengelola.dashboard') }}" class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-brand-600 flex items-center justify-center text-white shadow-md shadow-brand-600/25">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                            </div>
                            <div>
                                <span class="font-extrabold text-base text-slate-900 tracking-tight block leading-none">
                                    {{ $authUser->isAdmin() ? 'Admin Sistem' : 'Pengelola' }}
                                </span>
                                <span class="text-[11px] font-medium text-slate-400">
                                    Lapangan Badminton
                                </span>
                            </div>
                        </a>
                        <button type="button" @click="sidebarOpen = false" class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:text-slate-700">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <!-- Navigation Links -->
                    <nav class="p-4 space-y-1.5">
                        @if($authUser->isPengelola())
                            <div class="px-3 pt-1 pb-2 text-[10px] font-extrabold uppercase tracking-wider text-slate-400">
                                Menu Pengelola Arena
                            </div>

                            <a href="{{ route('pengelola.dashboard') }}"
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold transition {{ request()->routeIs('pengelola.dashboard') ? 'bg-brand-50 text-brand-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <svg class="w-5 h-5 {{ request()->routeIs('pengelola.dashboard') ? 'text-brand-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                </svg>
                                Dashboard
                            </a>

                            <a href="{{ route('pengelola.lapangan') }}"
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold transition {{ request()->routeIs('pengelola.lapangan*') ? 'bg-brand-50 text-brand-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <svg class="w-5 h-5 {{ request()->routeIs('pengelola.lapangan*') ? 'text-brand-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                                </svg>
                                Kelola Lapangan
                            </a>

                            <a href="{{ route('pengelola.verifikasi') }}"
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold transition {{ request()->routeIs('pengelola.verifikasi*') ? 'bg-brand-50 text-brand-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <svg class="w-5 h-5 {{ request()->routeIs('pengelola.verifikasi*') ? 'text-brand-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Verifikasi Pembayaran
                            </a>

                            <a href="{{ route('pengelola.laporan') }}"
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold transition {{ request()->routeIs('pengelola.laporan*') ? 'bg-brand-50 text-brand-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <svg class="w-5 h-5 {{ request()->routeIs('pengelola.laporan*') ? 'text-brand-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                                Laporan Booking
                            </a>

                        @elseif($authUser->isAdmin())
                            <div class="px-3 pt-1 pb-2 text-[10px] font-extrabold uppercase tracking-wider text-slate-400">
                                Menu Administrator
                            </div>

                            <a href="{{ route('admin.dashboard') }}"
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold transition {{ request()->routeIs('admin.dashboard') ? 'bg-brand-50 text-brand-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <svg class="w-5 h-5 {{ request()->routeIs('admin.dashboard') ? 'text-brand-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                </svg>
                                Dashboard
                            </a>

                            <a href="{{ route('admin.users') }}"
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold transition {{ request()->routeIs('admin.users*') ? 'bg-brand-50 text-brand-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <svg class="w-5 h-5 {{ request()->routeIs('admin.users*') ? 'text-brand-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                </svg>
                                Kelola Pengguna
                            </a>

                            <a href="{{ route('admin.lapangan') }}"
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold transition {{ request()->routeIs('admin.lapangan*') ? 'bg-brand-50 text-brand-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <svg class="w-5 h-5 {{ request()->routeIs('admin.lapangan*') ? 'text-brand-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                                Semua Lapangan
                            </a>

                            <a href="{{ route('admin.transaksi') }}"
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold transition {{ request()->routeIs('admin.transaksi*') ? 'bg-brand-50 text-brand-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                <svg class="w-5 h-5 {{ request()->routeIs('admin.transaksi*') ? 'text-brand-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                                Semua Transaksi
                            </a>
                        @endif
                    </nav>
                </div>

                <!-- Sidebar Footer: Profil & Logout -->
                <div class="p-4 border-t border-slate-100 space-y-3">
                    <div class="flex items-center gap-3 px-3 py-2 rounded-2xl bg-slate-50 border border-slate-200/70">
                        <div class="w-9 h-9 rounded-full bg-brand-600 text-white font-bold text-xs flex items-center justify-center shrink-0">
                            {{ strtoupper(substr($authUser->nama, 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-extrabold text-slate-900 truncate">{{ $authUser->nama }}</p>
                            <p class="text-[10px] font-bold uppercase text-brand-600">{{ $authUser->role }}</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold text-rose-600 bg-rose-50 hover:bg-rose-100 border border-rose-200/70 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            Keluar
                        </button>
                    </form>
                </div>
            </aside>

            <!-- Content Wrapper (Sidebar Mode) -->
            <div class="flex-1 flex flex-col min-w-0">
                <!-- Top Header Bar -->
                <header class="sticky top-0 z-30 h-16 bg-white/95 backdrop-blur-md border-b border-slate-200 px-4 sm:px-8 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <button type="button" @click="sidebarOpen = true" class="lg:hidden p-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>
                        <span class="text-sm font-bold text-slate-700">@yield('title', 'Dashboard')</span>
                    </div>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('home') }}" class="text-xs font-semibold text-slate-500 hover:text-brand-600 transition">
                            Beranda Publik
                        </a>
                        <span class="hidden sm:inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold bg-brand-50 text-brand-700 border border-brand-200 uppercase">
                            {{ $authUser->role }}
                        </span>
                    </div>
                </header>

                <!-- Flash Alerts -->
                <div class="max-w-7xl w-full mx-auto px-4 sm:px-8 pt-6">
                    @include('partials.alerts')
                </div>

                <!-- Main Workspace -->
                <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-8 py-6">
                    @yield('content')
                </main>
            </div>
        </div>

    @else
        <!-- ===================================================================== -->
        <!-- LAYOUT TOP NAVBAR UNTUK PELANGGAN (Figma Hal 3-6) & PUBLIK            -->
        <!-- ===================================================================== -->
        <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16 items-center">
                    <!-- Left: Brand Logo (Figma Hal 3: Lapangan Badminton) -->
                    <div class="flex items-center gap-6">
                        <a href="{{ $authUser ? route('pelanggan.dashboard') : route('home') }}" class="flex items-center gap-2.5 group">
                            <div class="w-9 h-9 rounded-xl bg-brand-600 flex items-center justify-center text-white shadow-md shadow-brand-600/25 group-hover:scale-105 transition-transform">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                            </div>
                            <span class="font-extrabold text-lg tracking-tight text-slate-900">Lapangan <span class="text-brand-600">Badminton</span></span>
                        </a>

                        @auth
                            <!-- Desktop Navigation Links (Sesuai Figma Hal 3-6) -->
                            <nav class="hidden md:flex items-center gap-1.5">
                                <a href="{{ route('pelanggan.dashboard') }}"
                                   class="px-3.5 py-2 rounded-xl text-sm font-bold transition {{ request()->routeIs('pelanggan.dashboard') ? 'bg-brand-50 text-brand-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                                    Cari Lapangan
                                </a>
                                <a href="{{ route('pelanggan.riwayat') }}"
                                   class="px-3.5 py-2 rounded-xl text-sm font-bold transition {{ request()->routeIs('pelanggan.riwayat*') ? 'bg-brand-50 text-brand-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                                    Riwayat
                                </a>
                                <a href="{{ route('pelanggan.notifikasi') }}"
                                   class="relative px-3.5 py-2 rounded-xl text-sm font-bold transition flex items-center gap-1.5 {{ request()->routeIs('pelanggan.notifikasi*') ? 'bg-brand-50 text-brand-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                                    <span>Notifikasi</span>
                                    @if($unreadCount > 0)
                                        <span class="px-1.5 py-0.5 text-[10px] font-extrabold bg-rose-500 text-white rounded-full">
                                            {{ $unreadCount }}
                                        </span>
                                    @endif
                                </a>
                            </nav>
                        @endauth
                    </div>

                    <!-- Right: User Profile & Mobile Menu Button -->
                    <div class="flex items-center gap-3">
                        @auth
                            <div class="hidden sm:flex items-center gap-2.5 bg-slate-50 border border-slate-200 px-3 py-1.5 rounded-full">
                                <div class="w-6 h-6 rounded-full bg-brand-600 text-white font-bold text-xs flex items-center justify-center">
                                    {{ strtoupper(substr($authUser->nama, 0, 1)) }}
                                </div>
                                <span class="text-xs font-bold text-slate-800">{{ $authUser->nama }}</span>
                                <span class="text-[10px] font-extrabold uppercase px-2 py-0.5 rounded-full bg-brand-100 text-brand-700">
                                    {{ $authUser->role }}
                                </span>
                            </div>

                            <form method="POST" action="{{ route('logout') }}" class="hidden md:inline">
                                @csrf
                                <button type="submit" class="text-xs font-bold text-slate-500 hover:text-rose-600 px-3 py-2 rounded-xl hover:bg-rose-50 transition">
                                    Keluar
                                </button>
                            </form>

                            <!-- Mobile Hamburger Toggle -->
                            <button type="button" @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden p-2 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                                    <path x-show="mobileMenuOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-700 hover:text-brand-600 px-3 py-1.5">Masuk</a>
                            <a href="{{ route('register') }}" class="text-sm font-semibold bg-brand-600 text-white px-4 py-2 rounded-xl shadow-sm hover:bg-brand-700 transition">Daftar</a>
                        @endauth
                    </div>
                </div>

                <!-- Mobile Navigation Drawer (Pelanggan) -->
                @auth
                    <div x-show="mobileMenuOpen" x-cloak class="md:hidden pb-4 pt-2 border-t border-slate-100 space-y-1.5">
                        <a href="{{ route('pelanggan.dashboard') }}" class="block px-3.5 py-2.5 rounded-xl text-sm font-bold {{ request()->routeIs('pelanggan.dashboard') ? 'bg-brand-50 text-brand-700' : 'text-slate-700' }}">
                            Cari Lapangan
                        </a>
                        <a href="{{ route('pelanggan.riwayat') }}" class="block px-3.5 py-2.5 rounded-xl text-sm font-bold {{ request()->routeIs('pelanggan.riwayat*') ? 'bg-brand-50 text-brand-700' : 'text-slate-700' }}">
                            Riwayat Booking
                        </a>
                        <a href="{{ route('pelanggan.notifikasi') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-bold {{ request()->routeIs('pelanggan.notifikasi*') ? 'bg-brand-50 text-brand-700' : 'text-slate-700' }}">
                            <span>Notifikasi</span>
                            @if($unreadCount > 0)
                                <span class="px-2 py-0.5 text-[10px] font-extrabold bg-rose-500 text-white rounded-full">{{ $unreadCount }}</span>
                            @endif
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="pt-2 border-t border-slate-100">
                            @csrf
                            <button type="submit" class="w-full text-left px-3.5 py-2.5 rounded-xl text-sm font-bold text-rose-600 hover:bg-rose-50">
                                Keluar ({{ $authUser->nama }})
                            </button>
                        </form>
                    </div>
                @endauth
            </div>
        </header>

        <!-- Flash Alerts -->
        <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 pt-6">
            @include('partials.alerts')
        </div>

        <!-- Main Content -->
        <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
            @yield('content')
        </main>
    @endif

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 mt-12 py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center text-xs text-slate-500 gap-2">
            <div>&copy; {{ date('Y') }} <strong>Aplikasi Booking Lapangan Olahraga Badminton</strong> — Kelompok 7 Teknik Informatika.</div>
            <div>Standar SRS IEEE 29148 &bull; Laravel MVC &bull; RBAC Aktif</div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>