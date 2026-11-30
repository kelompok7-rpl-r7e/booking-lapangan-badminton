@extends('layouts.app')

@section('title', 'Dashboard Pengelola')

@section('content')
@php
    $lapanganList = isset($lapangans) ? collect($lapangans) : collect();
    $bookingList = isset($bookings) ? collect($bookings) : collect();
    $recentList = isset($recentBookings) ? collect($recentBookings) : $bookingList->take(10);

    $totalLapanganVal = $totalLapangan ?? $lapanganList->count();
    $totalBookingVal = $totalBooking ?? ($totalBookings ?? $bookingList->count());
    $pendingVerifikasiVal = $pendingVerifikasi ?? 0;
    $totalPendapatanVal = $totalPendapatan ?? 0;
@endphp

<div class="space-y-8">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Dashboard Pengelola</h1>
            <p class="text-sm text-slate-500 mt-1">Kelola lapangan milik Anda, pantau jadwal booking, dan verifikasi pembayaran pelanggan.</p>
        </div>
    </div>

    <!-- Kartu Statistik -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-xs">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block mb-1">Total Lapangan</span>
            <div class="text-3xl font-black text-slate-900">{{ number_format((int) $totalLapanganVal, 0, ',', '.') }}</div>
            <span class="text-xs text-slate-500 mt-2 block">Unit aktif di bawah venue Anda</span>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-xs">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block mb-1">Total Pemesanan</span>
            <div class="text-3xl font-black text-slate-900">{{ number_format((int) $totalBookingVal, 0, ',', '.') }}</div>
            <span class="text-xs text-slate-500 mt-2 block">Akumulasi booking pelanggan</span>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-xs">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block mb-1">Menunggu Verifikasi</span>
            <div class="text-3xl font-black text-amber-600">{{ number_format((int) $pendingVerifikasiVal, 0, ',', '.') }}</div>
            <span class="text-xs text-slate-500 mt-2 block">Bukti bayar perlu diperiksa</span>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-xs">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block mb-1">Pendapatan Terkonfirmasi</span>
            <div class="text-2xl font-black text-brand-700">Rp{{ number_format((float) $totalPendapatanVal, 0, ',', '.') }}</div>
            <span class="text-xs text-slate-500 mt-2 block">Dari pesanan Confirmed &amp; Completed</span>
        </div>
    </div>

    <!-- Pemesanan Terbaru pada Lapangan Pengelola -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-6">
        <div>
            <h2 class="text-lg font-extrabold text-slate-900">Pemesanan Terbaru</h2>
            <p class="text-xs text-slate-500 mt-0.5">Daftar booking masuk untuk lapangan yang Anda kelola.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="text-xs font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                        <th class="pb-3">Kode &amp; Pelanggan</th>
                        <th class="pb-3">Lapangan</th>
                        <th class="pb-3">Jadwal Main</th>
                        <th class="pb-3">Total</th>
                        <th class="pb-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs font-medium">
                    @forelse($recentList as $b)
                        @php
                            $tglObj = !empty($b->tanggal)
                                ? ($b->tanggal instanceof \Carbon\Carbon ? $b->tanggal : \Carbon\Carbon::parse($b->tanggal))
                                : null;
                            $jamMulai = substr($b->jam_mulai ?? '00:00:00', 0, 5);
                            $jamSelesai = substr($b->jam_selesai ?? '00:00:00', 0, 5);
                            $namaPelanggan = $b->pelanggan->name ?? ($b->user->name ?? 'Pelanggan');
                            $namaLapangan = $b->lapangan->nama_lapangan ?? 'Lapangan Badminton';
                            $statusBayar = $b->pembayaran->status ?? null;
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition align-top">
                            <td class="py-4 pr-4">
                                <span class="font-mono text-[11px] font-bold text-slate-400 block">{{ $b->kode_booking ?? '-' }}</span>
                                <span class="font-extrabold text-slate-900 text-sm block mt-0.5">{{ $namaPelanggan }}</span>
                            </td>
                            <td class="py-4 pr-4 font-bold text-slate-900">
                                {{ $namaLapangan }}
                            </td>
                            <td class="py-4 pr-4 text-slate-700">
                                <span class="font-bold text-slate-900 block">{{ $tglObj ? $tglObj->translatedFormat('d M Y') : '-' }}</span>
                                <span class="text-[11px] text-slate-500 block mt-0.5">{{ str_replace(':', '.', $jamMulai) }} - {{ str_replace(':', '.', $jamSelesai) }} WIB</span>
                            </td>
                            <td class="py-4 pr-4">
                                <span class="font-black text-slate-900 block">Rp{{ number_format((float) ($b->total_harga ?? 0), 0, ',', '.') }}</span>
                                @if($statusBayar)
                                    <span class="text-[11px] text-slate-500 block mt-0.5">Bayar: {{ $statusBayar }}</span>
                                @endif
                            </td>
                            <td class="py-4">
                                <span class="inline-block px-3 py-1 rounded-full font-extrabold text-[10px] uppercase tracking-wider
                                    @if(($b->status ?? '') === 'Confirmed' || ($b->status ?? '') === 'Completed') bg-emerald-50 text-emerald-700 border border-emerald-200
                                    @elseif(($b->status ?? '') === 'Pending') bg-amber-50 text-amber-700 border border-amber-200
                                    @elseif(($b->status ?? '') === 'Expired') bg-slate-100 text-slate-500 border border-slate-200
                                    @else bg-rose-50 text-rose-700 border border-rose-200 @endif">
                                    {{ $b->status ?? '-' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-slate-400">
                                Belum ada data pemesanan untuk lapangan Anda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection