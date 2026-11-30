@extends('layouts.app')

@section('title', 'Semua Transaksi')

@section('content')
@php
    $transaksiList = isset($bookings)
        ? $bookings
        : (isset($transaksis) ? $transaksis : collect());
    $itemsCollection = $transaksiList instanceof \Illuminate\Pagination\AbstractPaginator
        ? $transaksiList->getCollection()
        : collect($transaksiList);
@endphp

<div class="space-y-8">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Semua Transaksi</h1>
            <p class="text-sm text-slate-500 mt-1">Pantau seluruh riwayat pemesanan lapangan, jadwal main, pembayaran, dan status transaksi.</p>
        </div>
    </div>

    <!-- Ringkasan Cepat -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-xs">
            <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Jumlah Data Ditampilkan</div>
            <div class="text-2xl font-black text-slate-900 mt-2">
                {{ number_format($itemsCollection->count(), 0, ',', '.') }}
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-xs">
            <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Nominal Tampil</div>
            <div class="text-2xl font-black text-brand-700 mt-2">
                Rp{{ number_format((float) $itemsCollection->sum('total_harga'), 0, ',', '.') }}
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-xs">
            <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Transaksi Terkonfirmasi / Selesai</div>
            <div class="text-2xl font-black text-emerald-700 mt-2">
                {{ number_format($itemsCollection->whereIn('status', ['Confirmed', 'Completed'])->count(), 0, ',', '.') }}
            </div>
        </div>
    </div>

    <!-- Tabel Semua Transaksi -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-6">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="text-xs font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                        <th class="pb-3">Kode &amp; Pelanggan</th>
                        <th class="pb-3">Lapangan &amp; Pengelola</th>
                        <th class="pb-3">Jadwal Main</th>
                        <th class="pb-3">Total</th>
                        <th class="pb-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs font-medium">
                    @forelse($itemsCollection as $b)
                        @php
                            $tglObj = !empty($b->tanggal)
                                ? ($b->tanggal instanceof \Carbon\Carbon ? $b->tanggal : \Carbon\Carbon::parse($b->tanggal))
                                : null;
                            $jamMulai = substr($b->jam_mulai ?? '00:00:00', 0, 5);
                            $jamSelesai = substr($b->jam_selesai ?? '00:00:00', 0, 5);
                            $namaPelanggan = $b->pelanggan->name ?? ($b->user->name ?? 'Pelanggan');
                            $namaLapangan = $b->lapangan->nama_lapangan ?? 'Lapangan Badminton';
                            $namaPengelola = $b->lapangan->pengelola->name ?? 'Venue Partner';
                            $statusBayar = $b->pembayaran->status ?? 'Pending';
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition align-top">
                            <td class="py-4 pr-4">
                                <span class="font-mono text-[11px] font-bold text-slate-400 block">{{ $b->kode_booking ?? '-' }}</span>
                                <span class="font-extrabold text-slate-900 text-sm block mt-0.5">{{ $namaPelanggan }}</span>
                                @if(!empty($b->catatan))
                                    <span class="text-[11px] text-slate-400 block mt-1">{{ $b->catatan }}</span>
                                @endif
                            </td>
                            <td class="py-4 pr-4">
                                <span class="font-bold text-slate-900 block">{{ $namaLapangan }}</span>
                                <span class="text-[11px] text-slate-400 block mt-0.5">{{ $namaPengelola }}</span>
                            </td>
                            <td class="py-4 pr-4 text-slate-700">
                                <span class="font-bold text-slate-900 block">{{ $tglObj ? $tglObj->translatedFormat('D, d M Y') : '-' }}</span>
                                <span class="text-[11px] text-slate-500 block mt-0.5">
                                    {{ str_replace(':', '.', $jamMulai) }} - {{ str_replace(':', '.', $jamSelesai) }} WIB
                                    @if(!empty($b->total_durasi))
                                        ({{ $b->total_durasi }} Jam)
                                    @endif
                                </span>
                            </td>
                            <td class="py-4 pr-4">
                                <span class="font-black text-slate-900 text-sm block">
                                    Rp{{ number_format((float) ($b->total_harga ?? 0), 0, ',', '.') }}
                                </span>
                                <span class="text-[11px] text-slate-500 block mt-0.5">Bayar: {{ $statusBayar }}</span>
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
                                Belum ada data transaksi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($transaksiList instanceof \Illuminate\Pagination\AbstractPaginator)
            <div class="pt-4 border-t border-slate-100">
                {{ $transaksiList->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection