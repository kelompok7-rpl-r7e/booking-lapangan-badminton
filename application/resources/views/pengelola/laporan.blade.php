@extends('layouts.app')

@section('title', 'Laporan Pendapatan & Transaksi')

@section('content')
@php
    $bookingList = isset($bookings) ? collect($bookings) : collect();
    $lapanganList = isset($lapangans) ? collect($lapangans) : collect();
    $selectedMonth = (int) ($month ?? now()->month);
    $selectedYear = (int) ($year ?? now()->year);

    $totalPendapatanVal = $totalPendapatan ?? $bookingList->whereIn('status', ['Confirmed', 'Completed'])->sum('total_harga');
    $totalTransaksiVal = $totalTransaksi ?? $bookingList->count();
    $totalLunasVal = $totalLunas ?? $bookingList->whereIn('status', ['Confirmed', 'Completed'])->count();
    $totalPendingVal = $totalPending ?? $bookingList->where('status', 'Pending')->count();
    $totalBatalVal = $totalBatal ?? $bookingList->whereNotIn('status', ['Confirmed', 'Completed', 'Pending'])->count();
@endphp

<div class="space-y-8">
    <!-- Header & Filter Periode -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Laporan Pengelola</h1>
            <p class="text-sm text-slate-500 mt-1">Rekap pendapatan bersih, jumlah transaksi, dan performa lapangan per periode.</p>
        </div>

        <form method="GET" action="{{ route('pengelola.laporan') }}" class="flex flex-wrap items-center gap-2">
            <select name="month" class="rounded-2xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-bold text-slate-700">
                @for($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ $selectedMonth === $m ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                    </option>
                @endfor
            </select>

            <select name="year" class="rounded-2xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-bold text-slate-700">
                @for($y = now()->year - 2; $y <= now()->year + 1; $y++)
                    <option value="{{ $y }}" {{ $selectedYear === $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>

            <button type="submit" class="px-4 py-2 rounded-2xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-extrabold transition cursor-pointer">
                Terapkan
            </button>
        </form>
    </div>

    <!-- Summary Metrics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block mb-1">Total Pendapatan Bersih</span>
            <div class="text-3xl font-black text-emerald-600">Rp{{ number_format((float) $totalPendapatanVal, 0, ',', '.') }}</div>
            <span class="text-xs text-slate-500 mt-2 block">{{ $totalLunasVal }} Transaksi Lunas</span>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block mb-1">Total Transaksi</span>
            <div class="text-3xl font-black text-slate-900">{{ number_format((int) $totalTransaksiVal, 0, ',', '.') }}</div>
            <span class="text-xs text-slate-500 mt-2 block">Periode {{ \Carbon\Carbon::create()->month($selectedMonth)->translatedFormat('M') }} {{ $selectedYear }}</span>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block mb-1">Menunggu / Pending</span>
            <div class="text-3xl font-black text-amber-600">{{ number_format((int) $totalPendingVal, 0, ',', '.') }}</div>
            <span class="text-xs text-slate-500 mt-2 block">Perlu tindak lanjut / verifikasi</span>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block mb-1">Dibatalkan / Ditolak</span>
            <div class="text-3xl font-black text-rose-600">{{ number_format((int) $totalBatalVal, 0, ',', '.') }}</div>
            <span class="text-xs text-slate-500 mt-2 block">Tidak dihitung sebagai pendapatan</span>
        </div>
    </div>

    <!-- Rincian Transaksi Periode -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-6">
        <div>
            <h2 class="text-lg font-extrabold text-slate-900">Rincian Transaksi Periode</h2>
            <p class="text-xs text-slate-500 mt-0.5">Daftar pesanan lapangan pada bulan dan tahun terpilih.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="text-xs font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                        <th class="pb-3">Kode &amp; Pelanggan</th>
                        <th class="pb-3">Lapangan</th>
                        <th class="pb-3">Jadwal Main</th>
                        <th class="pb-3">Nominal</th>
                        <th class="pb-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs font-medium">
                    @forelse($bookingList as $b)
                        @php
                            $tglObj = !empty($b->tanggal)
                                ? ($b->tanggal instanceof \Carbon\Carbon ? $b->tanggal : \Carbon\Carbon::parse($b->tanggal))
                                : null;
                            $jamMulai = substr($b->jam_mulai ?? '00:00:00', 0, 5);
                            $jamSelesai = substr($b->jam_selesai ?? '00:00:00', 0, 5);
                            $namaPelanggan = $b->pelanggan->name ?? ($b->user->name ?? 'Pelanggan');
                            $namaLapangan = $b->lapangan->nama_lapangan ?? 'Lapangan Badminton';
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition align-top">
                            <td class="py-4 pr-4">
                                <span class="font-mono text-[11px] font-bold text-slate-400 block">{{ $b->kode_booking ?? '-' }}</span>
                                <span class="font-extrabold text-slate-900 text-sm block mt-0.5">{{ $namaPelanggan }}</span>
                            </td>
                            <td class="py-4 pr-4 font-bold text-slate-900">{{ $namaLapangan }}</td>
                            <td class="py-4 pr-4 text-slate-700">
                                <span class="font-bold text-slate-900 block">{{ $tglObj ? $tglObj->translatedFormat('d M Y') : '-' }}</span>
                                <span class="text-[11px] text-slate-500 block mt-0.5">{{ str_replace(':', '.', $jamMulai) }} - {{ str_replace(':', '.', $jamSelesai) }} WIB</span>
                            </td>
                            <td class="py-4 pr-4 font-black text-slate-900">
                                Rp{{ number_format((float) ($b->total_harga ?? 0), 0, ',', '.') }}
                            </td>
                            <td class="py-4">
                                <span class="inline-block px-3 py-1 rounded-full font-extrabold text-[10px] uppercase tracking-wider
                                    @if(($b->status ?? '') === 'Confirmed' || ($b->status ?? '') === 'Completed') bg-emerald-50 text-emerald-700 border border-emerald-200
                                    @elseif(($b->status ?? '') === 'Pending') bg-amber-50 text-amber-700 border border-amber-200
                                    @else bg-rose-50 text-rose-700 border border-rose-200 @endif">
                                    {{ $b->status ?? '-' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-slate-400">
                                Tidak ada data transaksi pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection