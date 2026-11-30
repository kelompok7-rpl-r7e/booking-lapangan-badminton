@extends('layouts.app')

@section('title', 'Verifikasi Pembayaran')

@section('content')
@php
    $listBookings = isset($bookings) ? $bookings : collect();
    $rows = $listBookings instanceof \Illuminate\Pagination\AbstractPaginator
        ? $listBookings->getCollection()
        : collect($listBookings);
@endphp

<div class="space-y-8">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Verifikasi Pembayaran</h1>
            <p class="text-sm text-slate-500 mt-1">Periksa bukti pembayaran dan konfirmasi atau tolak pesanan masuk untuk lapangan Anda.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-6">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="text-xs font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                        <th class="pb-3">Kode &amp; Pelanggan</th>
                        <th class="pb-3">Lapangan</th>
                        <th class="pb-3">Jadwal Main</th>
                        <th class="pb-3">Total &amp; Bukti</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs font-medium">
                    @forelse($rows as $b)
                        @php
                            $tglObj = !empty($b->tanggal)
                                ? ($b->tanggal instanceof \Carbon\Carbon ? $b->tanggal : \Carbon\Carbon::parse($b->tanggal))
                                : null;
                            $jamMulai = substr($b->jam_mulai ?? '00:00:00', 0, 5);
                            $jamSelesai = substr($b->jam_selesai ?? '00:00:00', 0, 5);
                            $namaPelanggan = $b->pelanggan->name ?? ($b->user->name ?? 'Pelanggan');
                            $namaLapangan = $b->lapangan->nama_lapangan ?? 'Lapangan Badminton';
                            $buktiBayar = $b->pembayaran->bukti_bayar ?? null;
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
                                <span class="font-bold text-slate-900 block">{{ $tglObj ? $tglObj->translatedFormat('D, d M Y') : '-' }}</span>
                                <span class="text-[11px] text-slate-500 block mt-0.5">{{ str_replace(':', '.', $jamMulai) }} - {{ str_replace(':', '.', $jamSelesai) }} WIB</span>
                            </td>
                            <td class="py-4 pr-4">
                                <span class="font-black text-slate-900 text-sm block">
                                    Rp{{ number_format((float) ($b->total_harga ?? 0), 0, ',', '.') }}
                                </span>
                                @if(!empty($buktiBayar))
                                    <a href="{{ asset('storage/' . $buktiBayar) }}" target="_blank"
                                       class="inline-block text-[11px] font-bold text-brand-600 hover:underline mt-1">
                                        Lihat Bukti Bayar ↗
                                    </a>
                                @else
                                    <span class="text-[11px] text-slate-400 block mt-1">Belum ada bukti</span>
                                @endif
                                @if($statusBayar)
                                    <span class="text-[10px] text-slate-500 block mt-0.5">Bayar: {{ $statusBayar }}</span>
                                @endif
                            </td>
                            <td class="py-4 pr-4">
                                <span class="inline-block px-3 py-1 rounded-full font-extrabold text-[10px] uppercase tracking-wider
                                    @if(($b->status ?? '') === 'Confirmed' || ($b->status ?? '') === 'Completed') bg-emerald-50 text-emerald-700 border border-emerald-200
                                    @elseif(($b->status ?? '') === 'Pending') bg-amber-50 text-amber-700 border border-amber-200
                                    @elseif(($b->status ?? '') === 'Expired') bg-slate-100 text-slate-500 border border-slate-200
                                    @else bg-rose-50 text-rose-700 border border-rose-200 @endif">
                                    {{ $b->status ?? '-' }}
                                </span>
                            </td>
                            <td class="py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    @if(\Illuminate\Support\Facades\Route::has('pengelola.verifikasi.approve'))
                                        <form method="POST" action="{{ route('pengelola.verifikasi.approve', $b->id) }}">
                                            @csrf
                                            <button type="submit"
                                                    class="px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-extrabold transition cursor-pointer">
                                                Konfirmasi
                                            </button>
                                        </form>
                                    @endif

                                    @if(\Illuminate\Support\Facades\Route::has('pengelola.verifikasi.reject'))
                                        <form method="POST" action="{{ route('pengelola.verifikasi.reject', $b->id) }}">
                                            @csrf
                                            <button type="submit"
                                                    class="px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-[11px] font-extrabold transition cursor-pointer">
                                                Tolak
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-slate-400">
                                Belum ada pesanan yang perlu diverifikasi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($listBookings instanceof \Illuminate\Pagination\AbstractPaginator)
            <div class="pt-4 border-t border-slate-100">
                {{ $listBookings->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection