@extends('layouts.app')

@section('title', 'Kelola Lapangan Venue')

@section('content')
<div x-data="{ addModal: false, editModal: false, deleteModal: false, activeCourt: {} }" class="space-y-8">
    <!-- Header (Figma Hal 7, SRS FR-10) -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Kelola Unit Lapangan</h1>
            <p class="text-sm text-slate-500 mt-1">Daftarkan lapangan baru, perbarui tarif sewa, dan kendalikan status ketersediaan venue.</p>
        </div>
        <button type="button" @click="addModal = true" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-brand-600 hover:bg-brand-700 text-white font-extrabold text-xs shadow-md shadow-brand-500/25 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Lapangan Baru
        </button>
    </div>

    <!-- Court List Grid (Figma Hal 7) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($lapangans as $lap)
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between space-y-4">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-slate-100 text-slate-700">
                            {{ $lap->category }}
                        </span>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold
                            @if($lap->status === 'Tersedia') bg-emerald-50 text-emerald-700 border border-emerald-200
                            @elseif($lap->status === 'Perbaikan') bg-amber-50 text-amber-700 border border-amber-200
                            @else bg-rose-50 text-rose-700 border border-rose-200 @endif">
                            ● {{ $lap->status }}
                        </span>
                    </div>

                    <h3 class="text-lg font-black text-slate-900">{{ $lap->name }}</h3>
                    <p class="text-xs text-slate-500 mt-1 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                        {{ $lap->location ?? 'Arena Sport Venue' }}
                    </p>

                    <div class="mt-4 p-3 rounded-2xl bg-slate-50 border border-slate-100 space-y-1 text-xs">
                        <div class="flex justify-between">
                            <span class="text-slate-500">Tarif Sewa:</span>
                            <span class="font-extrabold text-brand-600">Rp{{ number_format($lap->price_per_hour, 0, ',', '.') }} / jam</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Tipe Lantai:</span>
                            <span class="font-bold text-slate-700">{{ $lap->tipe_lantai ?? 'Karpet Vinyl' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Venue:</span>
                            <span class="font-bold text-slate-700">{{ ($lap->is_indoor ?? true) ? '🏠 Indoor' : '☀️ Outdoor' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Jam Operasional:</span>
                            <span class="font-bold text-slate-700">{{ substr($lap->jam_buka ?? '08:00:00', 0, 5) }} – {{ substr($lap->jam_tutup ?? '23:00:00', 0, 5) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Total Booking Masuk:</span>
                            <span class="font-bold text-slate-900">{{ $lap->bookings_count }} Transaksi</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Slot Terjadwal:</span>
                            <span class="font-bold text-slate-700">{{ $lap->schedules_count }} Slot Mingguan</span>
                        </div>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                    <button type="button" 
                        @click="activeCourt = { id: {{ $lap->id }}, name: '{{ addslashes($lap->name) }}', category: '{{ $lap->category }}', price: {{ $lap->price_per_hour }}, location: '{{ addslashes($lap->location ?? '') }}', status: '{{ $lap->status }}', desc: '{{ addslashes($lap->description ?? '') }}' }; editModal = true"
                        class="px-4 py-2 rounded-xl border border-slate-200 text-slate-700 hover:border-brand-500 hover:text-brand-600 font-bold text-xs transition">
                        Edit Data
                    </button>
                    <button type="button" 
                        @click="activeCourt = { id: {{ $lap->id }}, name: '{{ addslashes($lap->name) }}' }; deleteModal = true"
                        class="px-4 py-2 rounded-xl border border-rose-200 text-rose-600 hover:bg-rose-50 font-bold text-xs transition">
                        Hapus
                    </button>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-12 text-slate-400 text-xs">
                Belum ada unit lapangan yang terdaftar di bawah akun pengelola Anda.
            </div>
        @endforelse
    </div>

    <!-- Modal Tambah Lapangan Baru (SRS FR-10) -->
    <div x-show="addModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm" style="display: none;">
        <div @click.away="addModal = false" class="bg-white rounded-3xl p-6 sm:p-8 max-w-lg w-full space-y-4 shadow-xl border border-slate-200 max-h-[90vh] overflow-y-auto">
            <h3 class="text-lg font-extrabold text-slate-900">Tambah Unit Lapangan Baru</h3>
            <p class="text-xs text-slate-500">Unit baru akan otomatis dibuatkan slot jadwal operasional sesuai jam yang Anda tentukan.</p>

            <form action="{{ route('pengelola.lapangan.store') }}" method="POST" class="space-y-4 text-xs font-medium">
                @csrf
                <div>
                    <label class="block text-slate-700 font-bold mb-1">Nama Lapangan</label>
                    <input type="text" name="name" required placeholder="Contoh: Badminton Court Karpet Pro 2" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-xs focus:bg-white">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-slate-700 font-bold mb-1">Kategori Olahraga</label>
                        <select name="category" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-xs focus:bg-white">
                            <option value="Badminton" selected>Badminton</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-slate-700 font-bold mb-1">Tarif Sewa (Rp / Jam)</label>
                        <input type="number" name="price_per_hour" required min="1000" step="5000" placeholder="60000" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-xs focus:bg-white">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-slate-700 font-bold mb-1">Tipe Lantai</label>
                        <select name="tipe_lantai" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-xs focus:bg-white">
                            <option value="Karpet Vinyl">Karpet Vinyl</option>
                            <option value="Kayu">Kayu</option>
                            <option value="Semen">Semen</option>
                            <option value="Rumput Sintetis">Rumput Sintetis</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-slate-700 font-bold mb-1">Jenis Venue</label>
                        <select name="is_indoor" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-xs focus:bg-white">
                            <option value="1">Indoor (dalam ruangan)</option>
                            <option value="0">Outdoor (luar ruangan)</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-slate-700 font-bold mb-1">Jam Buka</label>
                        <input type="time" name="jam_buka" required value="08:00" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-xs focus:bg-white">
                    </div>
                    <div>
                        <label class="block text-slate-700 font-bold mb-1">Jam Tutup</label>
                        <input type="time" name="jam_tutup" required value="23:00" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-xs focus:bg-white">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-slate-700 font-bold mb-1">Lokasi / Lantai</label>
                        <input type="text" name="location" required placeholder="Contoh: Hall A, Lantai 1" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-xs focus:bg-white">
                    </div>
                    <div>
                        <label class="block text-slate-700 font-bold mb-1">Status Lapangan</label>
                        <select name="status" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-xs focus:bg-white">
                            <option value="Tersedia">Tersedia</option>
                            <option value="Perbaikan">Perbaikan</option>
                            <option value="Tutup">Tutup</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-slate-700 font-bold mb-1">Deskripsi & Fasilitas</label>
                    <textarea name="description" rows="3" placeholder="Karpet vinyl standar BWF, penerangan LED pro, AC blower..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-xs focus:bg-white"></textarea>
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" @click="addModal = false" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-extrabold shadow-md shadow-brand-500/25">
                        Simpan Unit Lapangan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Lapangan (SRS FR-10) -->
    <div x-show="editModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm" style="display: none;">
        <div @click.away="editModal = false" class="bg-white rounded-3xl p-6 sm:p-8 max-w-lg w-full space-y-4 shadow-xl border border-slate-200">
            <h3 class="text-lg font-extrabold text-slate-900">Perbarui Data Lapangan</h3>

            <form :action="'/pengelola/lapangan/' + activeCourt.id" method="POST" class="space-y-4 text-xs font-medium">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-slate-700 font-bold mb-1">Nama Lapangan</label>
                    <input type="text" name="name" x-model="activeCourt.name" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-xs focus:bg-white">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-slate-700 font-bold mb-1">Kategori Olahraga</label>
                        <select name="category" x-model="activeCourt.category" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-xs focus:bg-white">
                            <option value="Badminton">Badminton</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-slate-700 font-bold mb-1">Tarif Sewa (Rp / Jam)</label>
                        <input type="number" name="price_per_hour" x-model="activeCourt.price" required min="1000" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-xs focus:bg-white">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-slate-700 font-bold mb-1">Lokasi / Hall</label>
                        <input type="text" name="location" x-model="activeCourt.location" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-xs focus:bg-white">
                    </div>
                    <div>
                        <label class="block text-slate-700 font-bold mb-1">Status Lapangan</label>
                        <select name="status" x-model="activeCourt.status" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-xs focus:bg-white">
                            <option value="Tersedia">Tersedia</option>
                            <option value="Perbaikan">Perbaikan</option>
                            <option value="Tutup">Tutup</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-slate-700 font-bold mb-1">Deskripsi</label>
                    <textarea name="description" x-model="activeCourt.desc" rows="3" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-xs focus:bg-white"></textarea>
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" @click="editModal = false" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-extrabold shadow-md shadow-brand-500/25">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Hapus Lapangan -->
    <div x-show="deleteModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm" style="display: none;">
        <div @click.away="deleteModal = false" class="bg-white rounded-3xl p-6 sm:p-8 max-w-md w-full space-y-4 shadow-xl border border-slate-200">
            <h3 class="text-lg font-extrabold text-slate-900">Konfirmasi Hapus Lapangan</h3>
            <p class="text-xs text-slate-500">
                Apakah Anda yakin ingin menghapus lapangan <span class="font-bold text-slate-900" x-text="activeCourt.name"></span>?
            </p>
            <p class="text-[11px] text-amber-700 bg-amber-50 p-3 rounded-2xl border border-amber-200">
                Sistem akan memverifikasi tidak ada transaksi booking aktif yang masih berjalan sebelum menghapus unit ini.
            </p>

            <form :action="'/pengelola/lapangan/' + activeCourt.id" method="POST" class="flex justify-end gap-3 pt-2">
                @csrf
                @method('DELETE')
                <button type="button" @click="deleteModal = false" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold shadow-md shadow-rose-500/25">
                    Ya, Hapus Lapangan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
