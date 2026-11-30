@extends('layouts.app')

@section('title', 'Kelola Pengguna Sistem')

@section('content')
<div x-data="{ addModal: false, editModal: false, deleteModal: false, activeUser: {} }" class="space-y-8">
    <!-- Header (Figma Hal 10, SRS FR-12) -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Manajemen Pengguna</h1>
            <p class="text-sm text-slate-500 mt-1">Kelola data seluruh akun pelanggan, mitra pengelola arena, dan administrator.</p>
        </div>
        <button type="button" @click="addModal = true" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-brand-600 hover:bg-brand-700 text-white font-extrabold text-xs shadow-md shadow-brand-500/25 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Pengguna Baru
        </button>
    </div>

    <!-- Filters & Search Bar -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm space-y-6">
        <form method="GET" action="{{ route('admin.users') }}" class="flex flex-col sm:flex-row items-center justify-between gap-4 border-b border-slate-100 pb-5">
            <div class="flex items-center gap-2 flex-wrap w-full sm:w-auto">
                <a href="{{ route('admin.users') }}" class="px-4 py-2 rounded-xl text-xs font-bold transition {{ empty($roleFilter) ? 'bg-brand-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Semua Role
                </a>
                <a href="{{ route('admin.users', ['role' => 'pelanggan']) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition {{ $roleFilter === 'pelanggan' ? 'bg-brand-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Pelanggan
                </a>
                <a href="{{ route('admin.users', ['role' => 'pengelola']) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition {{ $roleFilter === 'pengelola' ? 'bg-brand-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Pengelola
                </a>
                <a href="{{ route('admin.users', ['role' => 'admin']) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition {{ $roleFilter === 'admin' ? 'bg-brand-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Admin
                </a>
            </div>

            <div class="flex items-center gap-2 w-full sm:w-auto">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, email, hp..." class="px-3.5 py-2 text-xs rounded-xl border border-slate-200 bg-slate-50 focus:bg-white outline-none w-full sm:w-60">
                <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 text-white text-xs font-bold hover:bg-slate-900 transition">
                    Cari
                </button>
            </div>
        </form>

        <!-- User Table (Figma Hal 10) -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="text-xs font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                        <th class="pb-3">Pengguna</th>
                        <th class="pb-3">Kontak & No HP</th>
                        <th class="pb-3">Peran (Role)</th>
                        <th class="pb-3">Statistik Akun</th>
                        <th class="pb-3 text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs font-medium">
                    @forelse($users as $u)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4">
                                <span class="font-extrabold text-slate-900 block text-sm">{{ $u->name }}</span>
                                <span class="text-slate-500 font-mono text-[11px]">{{ $u->email }}</span>
                            </td>
                            <td class="py-4 text-slate-700">
                                {{ $u->phone ?? '-' }}
                            </td>
                            <td class="py-4">
                                <span class="px-3 py-1 rounded-full font-black text-[10px] uppercase tracking-wider
                                    @if($u->role === 'admin') bg-amber-50 text-amber-800 border border-amber-200
                                    @elseif($u->role === 'pengelola') bg-emerald-50 text-emerald-800 border border-emerald-200
                                    @else bg-brand-50 text-brand-700 border border-brand-100 @endif">
                                    {{ $u->role }}
                                </span>
                            </td>
                            <td class="py-4 text-slate-600">
                                @if($u->role === 'pelanggan')
                                    {{ $u->bookings_count }} Transaksi Booking
                                @elseif($u->role === 'pengelola')
                                    {{ $u->lapangans_count }} Unit Lapangan
                                @else
                                    Akses Penuh Sistem
                                @endif
                            </td>
                            <td class="py-4 text-right space-x-1">
                                {{-- Badge Status Aktif (SRS FR-14) --}}
                                @if($u->id !== auth()->id())
                                    <form action="{{ route('admin.users.toggleActive', $u->id) }}" method="POST" class="inline">
                                        @csrf @method('PATCH')
                                        <button type="submit" title="{{ ($u->is_active ?? true) ? 'Nonaktifkan akun' : 'Aktifkan akun' }}"
                                            class="px-2.5 py-1.5 rounded-xl font-bold text-xs transition border
                                            {{ ($u->is_active ?? true) ? 'border-emerald-200 text-emerald-700 hover:bg-emerald-50' : 'border-rose-200 text-rose-600 hover:bg-rose-50' }}">
                                            {{ ($u->is_active ?? true) ? '● Aktif' : '○ Nonaktif' }}
                                        </button>
                                    </form>
                                @endif
                                <button type="button" 
                                    @click="activeUser = { id: {{ $u->id }}, name: '{{ addslashes($u->name) }}', email: '{{ addslashes($u->email) }}', role: '{{ $u->role }}', phone: '{{ addslashes($u->phone ?? '') }}' }; editModal = true"
                                    class="px-3 py-1.5 rounded-xl border border-slate-200 text-slate-700 hover:border-brand-500 hover:text-brand-600 font-bold text-xs transition">
                                    Edit
                                </button>
                                @if($u->id !== auth()->id())
                                    <button type="button" 
                                        @click="activeUser = { id: {{ $u->id }}, name: '{{ addslashes($u->name) }}' }; deleteModal = true"
                                        class="px-3 py-1.5 rounded-xl border border-rose-200 text-rose-600 hover:bg-rose-50 font-bold text-xs transition">
                                        Hapus
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400">Tidak ada data pengguna yang sesuai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pt-4 border-t border-slate-100">
            {{ $users->links() }}
        </div>
    </div>

    <!-- Modal Tambah Pengguna Baru -->
    <div x-show="addModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm" style="display: none;">
        <div @click.away="addModal = false" class="bg-white rounded-3xl p-6 sm:p-8 max-w-md w-full space-y-4 shadow-xl border border-slate-200">
            <h3 class="text-lg font-extrabold text-slate-900">Tambah Akun Pengguna Baru</h3>

            <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-4 text-xs font-medium">
                @csrf
                <div>
                    <label class="block text-slate-700 font-bold mb-1">Nama Lengkap</label>
                    <input type="text" name="name" required placeholder="Contoh: Mitra Pengelola Senayan" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-xs focus:bg-white">
                </div>

                <div>
                    <label class="block text-slate-700 font-bold mb-1">Alamat Email</label>
                    <input type="email" name="email" required placeholder="pengelola@domain.com" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-xs focus:bg-white">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-slate-700 font-bold mb-1">Role / Peran</label>
                        <select name="role" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-xs focus:bg-white">
                            <option value="pengelola">Pengelola Lapangan</option>
                            <option value="pelanggan">Pelanggan</option>
                            <option value="admin">Administrator</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-slate-700 font-bold mb-1">Nomor Telepon / WA</label>
                        <input type="text" name="phone" placeholder="08123456789" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-xs focus:bg-white">
                    </div>
                </div>

                <div>
                    <label class="block text-slate-700 font-bold mb-1">Kata Sandi (Password)</label>
                    <input type="password" name="password" required minlength="6" placeholder="Minimal 6 karakter" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-xs focus:bg-white">
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" @click="addModal = false" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-extrabold shadow-md shadow-brand-500/25">
                        Simpan Akun
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Pengguna -->
    <div x-show="editModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm" style="display: none;">
        <div @click.away="editModal = false" class="bg-white rounded-3xl p-6 sm:p-8 max-w-md w-full space-y-4 shadow-xl border border-slate-200">
            <h3 class="text-lg font-extrabold text-slate-900">Perbarui Data Pengguna</h3>

            <form :action="'/admin/users/' + activeUser.id" method="POST" class="space-y-4 text-xs font-medium">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-slate-700 font-bold mb-1">Nama Lengkap</label>
                    <input type="text" name="name" x-model="activeUser.name" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-xs focus:bg-white">
                </div>

                <div>
                    <label class="block text-slate-700 font-bold mb-1">Email</label>
                    <input type="email" name="email" x-model="activeUser.email" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-xs focus:bg-white">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-slate-700 font-bold mb-1">Role</label>
                        <select name="role" x-model="activeUser.role" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-xs focus:bg-white">
                            <option value="pengelola">Pengelola</option>
                            <option value="pelanggan">Pelanggan</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-slate-700 font-bold mb-1">No Telepon</label>
                        <input type="text" name="phone" x-model="activeUser.phone" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-xs focus:bg-white">
                    </div>
                </div>

                <div>
                    <label class="block text-slate-700 font-bold mb-1">Ubah Kata Sandi (Kosongkan jika tidak diganti)</label>
                    <input type="password" name="password" minlength="6" placeholder="Ketik sandi baru..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-xs focus:bg-white">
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

    <!-- Modal Hapus Pengguna -->
    <div x-show="deleteModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm" style="display: none;">
        <div @click.away="deleteModal = false" class="bg-white rounded-3xl p-6 sm:p-8 max-w-md w-full space-y-4 shadow-xl border border-slate-200">
            <h3 class="text-lg font-extrabold text-slate-900">Konfirmasi Hapus Pengguna</h3>
            <p class="text-xs text-slate-500">
                Apakah Anda yakin ingin menghapus akun pengguna <span class="font-bold text-slate-900" x-text="activeUser.name"></span>? Semua data pemesanan yang terikat akan disesuaikan.
            </p>

            <form :action="'/admin/users/' + activeUser.id" method="POST" class="flex justify-end gap-3 pt-2">
                @csrf
                @method('DELETE')
                <button type="button" @click="deleteModal = false" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold shadow-md shadow-rose-500/25">
                    Hapus Akun
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
