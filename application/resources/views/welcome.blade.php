<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ApkLapangan - Booking Lapangan Badminton Online</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- CDN Tailwind CSS for instant beautiful styling without build dependency -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#EEF2FF',
                            100: '#E0E7FF',
                            500: '#6366F1',
                            600: '#4F46E5',
                            700: '#4338CA',
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-[#F8FAFC] text-[#1E293B] font-sans antialiased min-h-screen flex flex-col justify-between">

    <!-- Top Navigation Bar -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-18 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-brand-600 flex items-center justify-center text-white shadow-md shadow-brand-500/20">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <div>
                    <span class="text-xl font-extrabold tracking-tight text-slate-900">ApkLapangan</span>
                    <span class="hidden sm:inline-block ml-2 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-brand-50 text-brand-600 border border-brand-100">Badminton Web</span>
                </div>
            </div>

            <nav class="flex items-center gap-3">
                <a href="#fitur" class="text-sm font-semibold text-slate-600 hover:text-brand-600 px-3 py-2 transition">Fitur Utama</a>
                <a href="#lapangan" class="text-sm font-semibold text-slate-600 hover:text-brand-600 px-3 py-2 transition">Katalog</a>
                <a href="#status-sistem" class="text-sm font-semibold text-slate-600 hover:text-brand-600 px-3 py-2 transition">Status Server</a>
                @auth
                    @if(Auth::user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="text-sm font-bold text-white bg-amber-600 hover:bg-amber-700 px-4 py-2 rounded-xl shadow-sm transition">Panel Admin</a>
                    @elseif(Auth::user()->isPengelola())
                        <a href="{{ route('pengelola.dashboard') }}" class="text-sm font-bold text-white bg-emerald-600 hover:bg-emerald-700 px-4 py-2 rounded-xl shadow-sm transition">Panel Pengelola</a>
                    @else
                        <a href="{{ route('pelanggan.dashboard') }}" class="text-sm font-bold text-white bg-brand-600 hover:bg-brand-700 px-4 py-2 rounded-xl shadow-sm transition">Dashboard Saya</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-xs font-bold text-slate-500 hover:text-rose-600 px-2 py-1 transition">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-700 hover:text-brand-600 px-4 py-2 rounded-xl border border-slate-200 hover:border-slate-300 transition">Masuk</a>
                    <a href="{{ route('register') }}" class="text-sm font-semibold text-white bg-brand-600 hover:bg-brand-700 px-5 py-2.5 rounded-xl shadow-md shadow-brand-600/25 transition">Daftar Akun</a>
                @endauth
            </nav>
        </div>
    </header>

    <!-- Hero Section (Figma Hero Concept) -->
    <main class="flex-grow">
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-indigo-50 border border-indigo-100 text-brand-600 text-xs font-bold uppercase tracking-wider">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Sistem Booking Badminton Aktif
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-slate-900 tracking-tight leading-[1.15]">
                    Booking lapangan badminton, <span class="text-brand-600 underline decoration-indigo-200 decoration-wavy">tanpa ribet</span>.
                </h1>

                <p class="text-lg text-slate-600 max-w-xl leading-relaxed">
                    Cek jadwal kosong secara realtime, pilih slot jam favorit, dan bayar online dengan aman. Semua dalam satu tempat terpadu.
                </p>

                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <a href="#lapangan" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold shadow-lg shadow-brand-600/30 transition">
                        <span>Pilih Jadwal Main</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                    <a href="#status-sistem" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 font-semibold shadow-sm transition">
                        <span>Status Lingkungan</span>
                    </a>
                </div>

                <div class="grid grid-cols-3 gap-6 pt-6 border-t border-slate-200 max-w-lg">
                    <div>
                        <div class="text-2xl font-black text-slate-900">Realtime</div>
                        <div class="text-xs font-medium text-slate-500 mt-0.5">Ketersediaan Slot</div>
                    </div>
                    <div>
                        <div class="text-2xl font-black text-slate-900">Anti-Double</div>
                        <div class="text-xs font-medium text-slate-500 mt-0.5">Booking Protection</div>
                    </div>
                    <div>
                        <div class="text-2xl font-black text-slate-900">15 Menit</div>
                        <div class="text-xs font-medium text-slate-500 mt-0.5">Timer Auto-Expiry</div>
                    </div>
                </div>
            </div>

            <!-- Visual Preview Card (Figma Screen 3 Mockup) -->
            <div class="lg:col-span-5">
                <div class="bg-white rounded-3xl p-6 shadow-xl shadow-slate-200/60 border border-slate-200 space-y-5">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                        <div>
                            <h3 class="font-bold text-slate-900">Pilih Jadwal Main</h3>
                            <p class="text-xs text-slate-500">Ketersediaan slot diperbarui secara realtime</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-md text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Live</span>
                    </div>

                    <!-- Date picker row (Figma) -->
                    <div class="flex gap-2 overflow-x-auto pb-1 text-xs">
                        <div class="px-3 py-2 rounded-xl bg-brand-600 text-white font-bold shrink-0 shadow-sm cursor-pointer">Sel 17 Nov</div>
                        <div class="px-3 py-2 rounded-xl bg-slate-50 text-slate-700 font-medium shrink-0 border border-slate-200">Rab 18</div>
                        <div class="px-3 py-2 rounded-xl bg-slate-50 text-slate-700 font-medium shrink-0 border border-slate-200">Kam 19</div>
                        <div class="px-3 py-2 rounded-xl bg-slate-50 text-slate-700 font-medium shrink-0 border border-slate-200">Jum 20</div>
                    </div>

                    <!-- Court Card -->
                    <div class="rounded-2xl border-2 border-brand-500 p-4 bg-brand-50/20">
                        <div class="flex justify-between items-start">
                            <div>
                                <h4 class="font-bold text-slate-900">Lapangan A</h4>
                                <p class="text-xs text-slate-500">Karpet vinyl · Indoor</p>
                            </div>
                            <span class="text-sm font-extrabold text-brand-600">Rp60.000<span class="text-xs font-normal text-slate-500">/jam</span></span>
                        </div>

                        <!-- Time slot pills -->
                        <div class="grid grid-cols-4 gap-2 mt-4 text-xs font-semibold">
                            <span class="py-2 text-center rounded-lg bg-white border border-slate-200 text-slate-700">16.00</span>
                            <span class="py-2 text-center rounded-lg bg-white border border-slate-200 text-slate-700">17.00</span>
                            <span class="py-2 text-center rounded-lg bg-brand-600 text-white shadow-sm ring-2 ring-brand-400">18.00</span>
                            <span class="py-2 text-center rounded-lg bg-brand-600 text-white shadow-sm ring-2 ring-brand-400">19.00</span>
                            <span class="py-2 text-center rounded-lg bg-slate-100 text-slate-400 border border-slate-200 cursor-not-allowed">20.00</span>
                            <span class="py-2 text-center rounded-lg bg-white border border-slate-200 text-slate-700">21.00</span>
                            <span class="py-2 text-center rounded-lg bg-white border border-slate-200 text-slate-700">22.00</span>
                            <span class="py-2 text-center rounded-lg bg-white border border-slate-200 text-slate-700">23.00</span>
                        </div>
                        <div class="text-[10px] text-slate-500 mt-2 flex gap-3">
                            <span><span class="inline-block w-2 h-2 rounded-full bg-white border border-slate-300"></span> Putih: tersedia</span>
                            <span><span class="inline-block w-2 h-2 rounded-full bg-slate-300"></span> Abu: terisi</span>
                            <span><span class="inline-block w-2 h-2 rounded-full bg-brand-600"></span> Ungu: dipilih</span>
                        </div>
                    </div>

                    <!-- Summary box -->
                    <div class="bg-slate-50 rounded-xl p-3 text-xs border border-slate-200/80 space-y-1">
                        <div class="flex justify-between text-slate-600">
                            <span>Slot Dipilih</span>
                            <span class="font-semibold text-slate-900">18.00–20.00 (2 Jam)</span>
                        </div>
                        <div class="flex justify-between text-slate-900 font-bold pt-1 border-t border-slate-200">
                            <span>Total Biaya</span>
                            <span class="text-sm text-brand-600">Rp120.000</span>
                        </div>
                    </div>
                </div>
            </div>

        </section>

        <!-- System & Environment Status Section -->
        <section id="status-sistem" class="bg-white border-y border-slate-200 py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-8">
                    <h2 class="text-2xl font-bold text-slate-900">Status Fondasi Sistem (Laravel 12)</h2>
                    <p class="text-sm text-slate-500 mt-1">Konfigurasi lingkungan pengembangan dan konektivitas basis data</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200">
                        <div class="text-xs font-bold text-slate-500 uppercase tracking-wider">Framework Backend</div>
                        <div class="text-lg font-black text-slate-900 mt-1">Laravel 12.74</div>
                        <div class="text-xs text-emerald-600 font-semibold mt-1">✓ Berjalan Aktif (PHP {{ phpversion() }})</div>
                    </div>

                    <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200">
                        <div class="text-xs font-bold text-slate-500 uppercase tracking-wider">Koneksi Database</div>
                        <div class="text-lg font-black text-slate-900 mt-1">MySQL / MariaDB</div>
                        <div class="text-xs text-emerald-600 font-semibold mt-1">
                            ✓ Database: {{ config('database.connections.mysql.database') }} (Port 3306)
                        </div>
                    </div>

                    <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200">
                        <div class="text-xs font-bold text-slate-500 uppercase tracking-wider">Arsitektur & RBAC</div>
                        <div class="text-lg font-black text-slate-900 mt-1">3 Peran Pengguna</div>
                        <div class="text-xs text-brand-600 font-semibold mt-1">Pelanggan · Pengelola · Admin</div>
                    </div>

                    <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200">
                        <div class="text-xs font-bold text-slate-500 uppercase tracking-wider">Lokasi Proyek</div>
                        <div class="text-lg font-black text-slate-900 mt-1">Folder application</div>
                        <div class="text-xs text-slate-500 font-mono mt-1">C:\ApkLapangan\application</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Feature Grid (SRS Feature Matrix) -->
        <section id="fitur" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-xs font-bold text-brand-600 uppercase tracking-wider bg-brand-50 px-3 py-1 rounded-full border border-brand-100">Kebutuhan Fungsional SRS</span>
                <h2 class="text-3xl font-extrabold text-slate-900 mt-2">Dukungan Fitur 3 Peran Pengguna</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Role Pelanggan -->
                <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-brand-600 flex items-center justify-center font-black text-lg mb-4">
                        P
                    </div>
                    <h3 class="text-lg font-bold text-slate-900">Peran Pelanggan</h3>
                    <p class="text-xs text-slate-500 mt-1 mb-4">Pengguna penyewa lapangan olahraga badminton</p>
                    <ul class="space-y-2 text-xs text-slate-600">
                        <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Registrasi & Otentikasi mandiri</li>
                        <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Pilih jadwal slot jam realtime</li>
                        <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Pembayaran VA, E-Wallet & Transfer Manual</li>
                        <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Batalkan / Reschedule (min 2 jam)</li>
                        <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Riwayat booking & pusat notifikasi in-app</li>
                    </ul>
                </div>

                <!-- Role Pengelola -->
                <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-black text-lg mb-4">
                        M
                    </div>
                    <h3 class="text-lg font-bold text-slate-900">Peran Pengelola Lapangan</h3>
                    <p class="text-xs text-slate-500 mt-1 mb-4">Mitra pengelola venue dan operasional sewa</p>
                    <ul class="space-y-2 text-xs text-slate-600">
                        <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Kelola data unit lapangan miliknya (NFR-17)</li>
                        <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Atur jam operasional & tarif sewa/jam</li>
                        <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Verifikasi bukti bayar manual (Setujui/Tolak)</li>
                        <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Dashboard laporan omset & okupansi</li>
                        <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Grafik booking harian/bulanan</li>
                    </ul>
                </div>

                <!-- Role Admin -->
                <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center font-black text-lg mb-4">
                        A
                    </div>
                    <h3 class="text-lg font-bold text-slate-900">Peran Admin Sistem</h3>
                    <p class="text-xs text-slate-500 mt-1 mb-4">Super Administrator pengawas sistem global</p>
                    <ul class="space-y-2 text-xs text-slate-600">
                        <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Akses penuh seluruh data sistem (NFR-18)</li>
                        <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Kelola seluruh pengguna & nonaktifkan akun</li>
                        <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Monitoring seluruh lapangan lintas pengelola</li>
                        <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Monitoring seluruh transaksi global sistem</li>
                        <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Filter status: Semua, Pending, Expired</li>
                    </ul>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <span class="font-extrabold text-slate-900">ApkLapangan</span>
                <span class="text-xs text-slate-500">— Proyek Rekayasa Perangkat Lunak 2026</span>
            </div>
            <div class="text-xs text-slate-500">
                Kelompok 7 · Teknik Informatika Universitas Indraprasta PGRI
            </div>
        </div>
    </footer>

</body>
</html>
