<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Masuk') - ApkLapangan Badminton</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- CDN Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#EEF2FF',
                            100: '#E0E7FF',
                            500: '#5865F2',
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
<body class="bg-[#EEF2FF] font-sans antialiased min-h-screen flex items-center justify-center p-4 sm:p-6 lg:p-8">

    <div class="w-full max-w-5xl bg-white rounded-[32px] shadow-2xl shadow-indigo-500/10 border border-indigo-100 overflow-hidden grid grid-cols-1 lg:grid-cols-12 min-h-[580px]">
        
        <!-- Left Side: Figma Brand Banner -->
        <div class="lg:col-span-6 bg-[#EEF2FF] p-8 lg:p-14 flex flex-col justify-between relative overflow-hidden">
            <div>
                <!-- Brand Icon from Figma -->
                <a href="{{ url('/') }}" class="inline-flex w-14 h-14 rounded-2xl bg-brand-600 items-center justify-center text-white shadow-lg shadow-brand-600/30 mb-10 hover:opacity-90 transition">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </a>

                <h1 class="text-3xl sm:text-4xl lg:text-[40px] font-extrabold text-slate-900 leading-[1.2] tracking-tight mb-4">
                    @yield('hero-title')
                </h1>

                <p class="text-slate-600 text-sm sm:text-base leading-relaxed max-w-md">
                    @yield('hero-subtitle')
                </p>
            </div>

            <div class="pt-8 border-t border-indigo-100/80 flex items-center justify-between text-xs text-slate-500 font-medium">
                <span>ApkLapangan Badminton Web</span>
                <span>RPL Kelompok 7</span>
            </div>
        </div>

        <!-- Right Side: Form Container -->
        <div class="lg:col-span-6 p-8 lg:p-14 flex flex-col justify-center bg-white">
            <div class="w-full max-w-sm mx-auto">
                @if (session('success'))
                    <div class="mb-5 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-5 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold flex items-center gap-2">
                        <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if (session('info'))
                    <div class="mb-5 p-3.5 rounded-xl bg-indigo-50 border border-indigo-200 text-brand-700 text-xs font-semibold flex items-center gap-2">
                        <svg class="w-4 h-4 text-brand-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ session('info') }}</span>
                    </div>
                @endif

                @yield('form-content')
            </div>
        </div>

    </div>

</body>
</html>
