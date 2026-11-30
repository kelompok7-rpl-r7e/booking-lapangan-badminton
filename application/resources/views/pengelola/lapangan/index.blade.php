@extends('layouts.app')

@section('title', 'Kelola Lapangan')

@section('content')
@php
    $listLapangan = isset($lapangans) ? collect($lapangans) : collect();
@endphp

<div class="space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Kelola Lapangan</h1>
            <p class="text-sm text-slate-500 mt-1">Daftar lapangan badminton yang berada di bawah pengelolaan Anda.</p>
        </div>

        @if(\Illuminate\Support\Facades\Route::has('pengelola.lapangan.create'))
            <a href="{{ route('pengelola.lapangan.create') }}"
               class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-extrabold shadow-xs transition">
                + Tambah Lapangan
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="text-xs font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                        <th class="pb-3">Nama Lapangan</th>
                        <th class="pb-3">Jenis Lantai</th>
                        <th class="pb-3">Harga / Jam</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3">Total Booking</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs font-medium">
                    @forelse($listLapangan as $lap)
                        @php
                            $namaLap = $lap->nama_lapangan ?? ($lap->name ?? 'Lapangan Badminton');
                            $lantai = $lap->jenis_lantai ?? '-';
                            $harga = (float) ($lap->harga_per_jam ?? 0);
                            $status = $lap->status ?? 'Tersedia';
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition align-top">
                            <td class="py-4 pr-4">
                                <span class="font-extrabold text-slate-900 text-sm block">{{ $namaLap }}</span>
                                @if(!empty($lap->lokasi))
                                    <span class="text-[11px] text-slate-400 block mt-0.5">{{ $lap->lokasi }}</span>
                                @endif
                            </td>
                            <td class="py-4 pr-4 text-slate-700 font-semibold">
                                {{ $lantai }}
                            </td>
                            <td class="py-4 pr-4 font-black text-slate-900">
                                Rp{{ number_format($harga, 0, ',', '.') }}
                            </td>
                            <td class="py-4 pr-4">
                                <span class="inline-block px-3 py-1 rounded-full font-extrabold text-[10px] uppercase tracking-wider
                                    @if(in_array($status, ['Tersedia', 'Aktif', 'Available'])) bg-emerald-50 text-emerald-700 border border-emerald-200
                                    @else bg-amber-50 text-amber-700 border border-amber-200 @endif">
                                    {{ $status }}
                                </span>
                            </td>
                            <td class="py-4 font-bold text-slate-700">
                                {{ number_format((int) ($lap->bookings_count ?? 0), 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-slate-400">
                                Belum ada data lapangan pada akun pengelola ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection