@extends('layouts.app')

@section('title', 'Semua Lapangan Sistem')

@section('content')
<div class="space-y-8">
    <!-- Header (Figma Hal 11, SRS FR-13) -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Katalog Lapangan Global</h1>
            <p class="text-sm text-slate-500 mt-1">Pemantauan sentral seluruh fasilitas lapangan badminton dan olahraga mitra di sistem.</p>
        </div>

        <form method="GET" action="{{ route('admin.lapangan') }}" class="flex items-center gap-2">
            <select name="category" class="px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-700 shadow-sm">
                <option value="">Semua Kategori</option>
                <option value="Badminton" {{ $category === 'Badminton' ? 'selected' : '' }}>Badminton</option>
            </select>
            <select name="status" class="px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-700 shadow-sm">
                <option value="">Semua Status</option>
                <option value="Tersedia" {{ $status === 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="Perbaikan" {{ $status === 'Perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                <option value="Tutup" {{ $status === 'Tutup' ? 'selected' : '' }}>Tutup</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-extrabold text-xs shadow-sm transition">
                Filter
            </button>
        </form>
    </div>

    <!-- Court Table Grid (Figma Hal 11) -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm space-y-4">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="text-xs font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                        <th class="pb-3">Unit Lapangan</th>
                        <th class="pb-3">Mitra Pengelola Venue</th>
                        <th class="pb-3">Kategori</th>
                        <th class="pb-3">Tarif / Jam</th>
                        <th class="pb-3">Status Venue</th>
                        <th class="pb-3 text-right">Total Pemesanan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs font-medium">
                    @forelse($lapangans as $lap)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4">
                                <span class="font-extrabold text-slate-900 block text-sm">{{ $lap->name }}</span>
                                <span class="text-slate-400 text-[11px]">{{ $lap->location ?? 'Arena Sport Venue' }}</span>
                            </td>
                            <td class="py-4 font-bold text-slate-800">
                                {{ $lap->pengelola->name ?? 'Pengelola Terhapus' }}<br>
                                <span class="text-slate-400 font-normal font-mono text-[10px]">{{ $lap->pengelola->email ?? '' }}</span>
                            </td>
                            <td class="py-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-slate-100 text-slate-700">
                                    {{ $lap->category }}
                                </span>
                            </td>
                            <td class="py-4 font-black text-brand-600">
                                Rp{{ number_format($lap->price_per_hour, 0, ',', '.') }}
                            </td>
                            <td class="py-4">
                                <span class="px-2.5 py-1 rounded-full font-bold text-[10px]
                                    @if($lap->status === 'Tersedia') bg-emerald-50 text-emerald-700 border border-emerald-200
                                    @elseif($lap->status === 'Perbaikan') bg-amber-50 text-amber-700 border border-amber-200
                                    @else bg-rose-50 text-rose-700 border border-rose-200 @endif">
                                    ● {{ $lap->status }}
                                </span>
                            </td>
                            <td class="py-4 text-right font-black text-slate-900">
                                {{ $lap->bookings_count }} Order
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400">Tidak ada unit lapangan yang sesuai kriteria pencarian.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pt-4 border-t border-slate-100">
            {{ $lapangans->links() }}
        </div>
    </div>
</div>
@endsection
