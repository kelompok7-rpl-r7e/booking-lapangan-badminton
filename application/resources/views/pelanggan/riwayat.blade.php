@extends('layouts.app')

@section('title', 'Riwayat Pemesanan')

@section('content')
<div class="space-y-8">
    <!-- Header & Filter Tabs -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Riwayat Pemesanan</h1>
            <p class="text-sm text-slate-500 mt-1">Kelola tiket, bukti pembayaran, dan pembatalan jadwal bermain Anda.</p>
        </div>

        <div class="inline-flex p-1 rounded-2xl bg-slate-100 border border-slate-200 self-start sm:self-auto">
            <a href="{{ route('pelanggan.riwayat', ['tab' => 'semua']) }}"
               class="px-4 py-2 rounded-xl text-xs font-bold transition {{ ($tab ?? 'semua') === 'semua' ? 'bg-white text-brand-700 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                Semua
            </a>
            <a href="{{ route('pelanggan.riwayat', ['tab' => 'aktif']) }}"
               class="px-4 py-2 rounded-xl text-xs font-bold transition {{ ($tab ?? 'semua') === 'aktif' ? 'bg-white text-brand-700 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                Aktif
            </a>
            <a href="{{ route('pelanggan.riwayat', ['tab' => 'selesai']) }}"
               class="px-4 py-2 rounded-xl text-xs font-bold transition {{ ($tab ?? 'semua') === 'selesai' ? 'bg-white text-brand-700 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                Selesai / Batal
            </a>
        </div>
    </div>

    <!-- Tabel Riwayat -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-6">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="text-xs font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                        <th class="pb-3">Kode &amp; Lapangan</th>
                        <th class="pb-3">Jadwal Main</th>
                        <th class="pb-3">Total</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs font-medium">
                    @forelse($bookings as $b)
                        @php
                            $tglObj = $b->tanggal instanceof \Carbon\Carbon
                                ? $b->tanggal
                                : \Carbon\Carbon::parse($b->tanggal);
                            $tglStr = $tglObj->format('Y-m-d');
                            $tglLabel = $tglObj->translatedFormat('D, d M Y');
                            $jamMulaiStr = substr($b->jam_mulai ?? '00:00:00', 0, 5);
                            $jamSelesaiStr = substr($b->jam_selesai ?? '00:00:00', 0, 5);
                            $scheduledDateTime = \Carbon\Carbon::parse($tglStr . ' ' . ($b->jam_mulai ?? '00:00:00'));
                            $canAlter = in_array($b->status, ['Pending', 'Confirmed']) && now()->diffInHours($scheduledDateTime, false) >= 2;
                            $statusBayar = $b->pembayaran->status ?? 'Pending';
                            $namaLapangan = $b->lapangan->nama_lapangan ?? 'Lapangan Badminton';
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition align-top">
                            <td class="py-4 pr-4">
                                <span class="font-mono text-[11px] font-bold text-slate-400 block">{{ $b->kode_booking }}</span>
                                <span class="font-extrabold text-slate-900 text-sm block mt-0.5">{{ $namaLapangan }}</span>
                                @if($b->catatan)
                                    <span class="text-[11px] text-slate-400 block mt-1">{{ $b->catatan }}</span>
                                @endif
                            </td>
                            <td class="py-4 pr-4 text-slate-700">
                                <div class="font-bold text-slate-900">{{ $tglLabel }}</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">
                                    {{ str_replace(':', '.', $jamMulaiStr) }}–{{ str_replace(':', '.', $jamSelesaiStr) }} ({{ $b->total_durasi }} Jam)
                                </div>
                            </td>
                            <td class="py-4 pr-4">
                                <div class="font-black text-slate-900 text-sm">
                                    Rp{{ number_format($b->total_harga, 0, ',', '.') }}
                                </div>
                                <div class="text-[11px] text-slate-500 mt-0.5">Bayar: {{ $statusBayar }}</div>
                            </td>
                            <td class="py-4 pr-4">
                                <span class="inline-block px-3 py-1 rounded-full font-extrabold text-[10px] uppercase tracking-wider
                                    @if($b->status === 'Confirmed' || $b->status === 'Completed') bg-emerald-50 text-emerald-700 border border-emerald-200
                                    @elseif($b->status === 'Pending') bg-amber-50 text-amber-700 border border-amber-200
                                    @elseif($b->status === 'Expired') bg-slate-100 text-slate-500 border border-slate-200
                                    @else bg-rose-50 text-rose-700 border border-rose-200 @endif">
                                    {{ $b->status }}
                                </span>
                            </td>
                            <td class="py-4 text-right space-y-2">
                                @if($b->status === 'Pending')
                                    <div>
                                        <a href="{{ route('pelanggan.checkout', $b->id) }}"
                                           class="inline-block px-3.5 py-1.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs shadow-xs transition">
                                            Bayar / Upload Bukti
                                        </a>
                                    </div>
                                @endif

                                @if($canAlter)
                                    <form method="POST"
                                          action="{{ route('pelanggan.riwayat.cancel', $b->id) }}"
                                          onsubmit="return confirm('Yakin ingin membatalkan pesanan {{ $b->kode_booking }}?');"
                                          class="flex flex-col sm:flex-row sm:justify-end items-stretch sm:items-center gap-1.5">
                                        @csrf
                                        <input type="text"
                                               name="reason"
                                               required
                                               placeholder="Alasan batal..."
                                               class="px-2.5 py-1.5 rounded-xl border border-slate-200 text-xs text-slate-700 w-full sm:w-36 focus:outline-none focus:ring-2 focus:ring-rose-500">
                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 font-bold text-xs transition cursor-pointer">
                                            Batalkan
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-slate-400">
                                Belum ada riwayat pemesanan pada kategori ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($bookings, 'links'))
            <div class="pt-4 border-t border-slate-100">
                {{ $bookings->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection