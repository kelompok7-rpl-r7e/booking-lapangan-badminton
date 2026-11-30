@extends('layouts.app')

@section('title', 'Pilih Jadwal Main')

@section('content')
<div x-data="bookingApp()" x-init="init()" class="space-y-8">
    <!-- Header Greeting (Figma Hal 3) -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Pilih jadwal main</h1>
            <p class="text-sm text-slate-500 mt-1">Ketersediaan slot diperbarui secara realtime. Selamat datang, {{ $user->nama }}.</p>
        </div>
        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl text-xs font-bold bg-brand-50 text-brand-700 border border-brand-200 self-start sm:self-auto">
            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
            Ketersediaan Realtime
        </span>
    </div>

    <!-- Booking Interface Section (Figma Halaman 3) -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-6">
        <!-- Horizontal Date Selector -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 border-b border-slate-100 pb-6">
            <div>
                <h2 class="text-base font-extrabold text-slate-900">Pilih Tanggal Main</h2>
                <p class="text-xs text-slate-500">Pilih tanggal untuk menampilkan jadwal kosong</p>
            </div>

            <div class="flex items-center gap-2 flex-wrap">
                <template x-for="day in quickDays" :key="day.date">
                    <button type="button"
                        @click="selectDate(day.date)"
                        :class="selectedDate === day.date ? 'bg-brand-600 text-white shadow-md shadow-brand-500/25 ring-2 ring-brand-400' : 'bg-slate-50 hover:bg-slate-100 text-slate-700 border border-slate-200'"
                        class="px-4 py-2 rounded-2xl text-xs font-bold transition flex flex-col items-center min-w-[76px]">
                        <span x-text="day.dayName" class="text-[10px] uppercase font-semibold opacity-80"></span>
                        <span x-text="day.label" class="text-sm font-extrabold"></span>
                    </button>
                </template>

                <input type="date"
                    x-model="selectedDate"
                    @change="fetchSlots()"
                    :min="todayDate"
                    class="px-3.5 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-brand-500">
            </div>
        </div>

        <!-- Court Cards (Figma Hal 3: Lapangan A · Karpet vinyl · Indoor · Rp60.000/jam) -->
        <div>
            <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-400 mb-3">Pilihan Lapangan Badminton</label>
            @if($lapangans->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($lapangans as $lapangan)
                        <div @click="selectCourt({{ $lapangan->id }})"
                            :class="selectedCourtId === {{ $lapangan->id }} ? 'border-brand-600 bg-brand-50/25 ring-2 ring-brand-500/20 shadow-sm' : 'border-slate-200 bg-white hover:border-slate-300'"
                            class="cursor-pointer rounded-2xl border-2 p-5 transition flex flex-col justify-between">
                            <div>
                                <div class="flex justify-between items-start mb-2">
                                    <span class="text-xs font-semibold text-slate-500">
                                        {{ $lapangan->tipe_lantai ?? 'Karpet Vinyl' }} &middot; {{ ($lapangan->is_indoor ?? true) ? 'Indoor' : 'Outdoor' }}
                                    </span>
                                    <span class="text-xs font-bold text-emerald-600 flex items-center gap-1">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> {{ $lapangan->status }}
                                    </span>
                                </div>
                                <h3 class="font-extrabold text-slate-900 text-base leading-snug">{{ $lapangan->nama_lapangan }}</h3>
                                @if($lapangan->location)
                                    <p class="text-xs text-slate-400 mt-1 line-clamp-1">{{ $lapangan->location }}</p>
                                @endif
                            </div>
                            <div class="mt-4 pt-3 border-t border-slate-100 flex items-baseline justify-between">
                                <span class="text-[11px] text-slate-400">Tarif sewa</span>
                                <span class="text-base font-black text-brand-600">Rp{{ number_format($lapangan->harga_sewa, 0, ',', '.') }}/jam</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="rounded-2xl border border-dashed border-slate-300 p-8 text-center text-xs text-slate-500">
                    Belum ada unit lapangan berstatus Tersedia di database.
                </div>
            @endif
        </div>

        <!-- Slot Time Selector (Figma Hal 3: Putih tersedia · Abu terisi · Ungu dipilih) -->
        <div class="pt-4 border-t border-slate-100">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">
                        Slot jam &middot; <span class="text-brand-600" x-text="courtName"></span>
                    </h3>
                    <p class="text-xs text-slate-500">Pilih satu atau beberapa jam bermain secara berurutan</p>
                </div>
                <div class="flex items-center gap-4 text-xs font-bold text-slate-600">
                    <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-md bg-white border border-slate-300"></span> Putih: tersedia</span>
                    <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-md bg-slate-200"></span> Abu: terisi</span>
                    <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-md bg-brand-600"></span> Ungu: dipilih</span>
                </div>
            </div>

            <div x-show="loading" class="py-10 text-center text-sm font-semibold text-slate-400">
                Memuat slot jadwal dari database...
            </div>

            <div x-show="!loading" class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 lg:grid-cols-8 gap-2.5">
                <template x-for="slot in slots" :key="slot.start_time">
                    <button type="button"
                        @click="toggleSlot(slot)"
                        :disabled="!slot.is_available"
                        :class="{
                            'bg-brand-600 text-white shadow-md shadow-brand-500/25 ring-2 ring-brand-400': isSlotSelected(slot.start_time),
                            'bg-white text-slate-800 border border-slate-200 hover:border-brand-500 hover:bg-brand-50/20': slot.is_available && !isSlotSelected(slot.start_time),
                            'bg-slate-200/70 text-slate-400 border border-slate-200 cursor-not-allowed': !slot.is_available
                        }"
                        class="p-3 rounded-2xl text-center font-bold text-xs transition flex flex-col items-center justify-center gap-0.5">
                        <span x-text="slot.display" class="font-extrabold text-sm"></span>
                        <span x-text="slot.status" class="text-[10px] opacity-80"></span>
                    </button>
                </template>
            </div>
        </div>

        <!-- Ringkasan Booking (Figma Hal 3: Lapangan, Tanggal, Jam, Total, Booking Sekarang) -->
        <div class="bg-slate-50 rounded-2xl p-6 border border-slate-200 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 w-full md:w-auto">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block">Lapangan</span>
                    <span class="text-sm font-extrabold text-slate-900" x-text="courtName"></span>
                </div>
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block">Tanggal</span>
                    <span class="text-sm font-extrabold text-slate-900" x-text="selectedDate"></span>
                </div>
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block">Jam</span>
                    <span class="text-sm font-extrabold text-slate-900" x-text="selectedSlotsRange()"></span>
                </div>
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block">Total</span>
                    <span class="text-base font-black text-brand-600" x-text="formatRupiah(totalPrice)"></span>
                </div>
            </div>

            <form method="POST" action="{{ route('pelanggan.booking.store') }}" class="w-full md:w-auto">
                @csrf
                <input type="hidden" name="lapangan_id" :value="selectedCourtId">
                <input type="hidden" name="booking_date" :value="selectedDate">
                <template x-for="s in selectedSlots" :key="s">
                    <input type="hidden" name="slots[]" :value="s">
                </template>

                <button type="submit"
                    :disabled="selectedSlots.length === 0"
                    :class="selectedSlots.length > 0 ? 'bg-brand-600 hover:bg-brand-700 text-white shadow-lg shadow-brand-500/25' : 'bg-slate-200 text-slate-400 cursor-not-allowed'"
                    class="w-full md:w-auto px-6 py-3.5 rounded-2xl font-extrabold text-sm transition">
                    Booking Sekarang
                </button>
            </form>
        </div>
    </div>

    <!-- Riwayat Booking Terbaru (Figma Hal 5 Preview - Data Real Database) -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-6">
        <div class="flex items-center justify-between border-b border-slate-100 pb-5">
            <div>
                <h2 class="text-lg font-extrabold text-slate-900">Riwayat Booking Terbaru</h2>
                <p class="text-xs text-slate-500">Daftar transaksi pemesanan Anda</p>
            </div>
            <a href="{{ route('pelanggan.riwayat') }}" class="text-xs font-bold text-brand-600 hover:underline">
                Lihat Semua Riwayat →
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="text-xs font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                        <th class="pb-3">Lapangan</th>
                        <th class="pb-3">Jadwal</th>
                        <th class="pb-3">Total</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs font-medium">
                    @forelse($bookings->take(5) as $b)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4">
                                <span class="font-extrabold text-slate-900 block">{{ $b->lapangan->nama_lapangan ?? 'Lapangan' }}</span>
                                <span class="text-[11px] font-mono text-slate-400">{{ $b->kode_booking }}</span>
                            </td>
                            <td class="py-4 text-slate-700">
                                {{ \Carbon\Carbon::parse($b->tanggal)->translatedFormat('D, d M Y') }} &middot;
                                {{ str_replace(':', '.', substr($b->jam_mulai, 0, 5)) }}–{{ str_replace(':', '.', substr($b->jam_selesai, 0, 5)) }}
                            </td>
                            <td class="py-4 font-black text-slate-900">
                                Rp{{ number_format($b->total_harga, 0, ',', '.') }}
                            </td>
                            <td class="py-4">
                                <span class="px-3 py-1 rounded-full font-extrabold text-[10px] uppercase tracking-wider
                                    @if($b->status === 'Confirmed' || $b->status === 'Completed') bg-emerald-50 text-emerald-700 border border-emerald-200
                                    @elseif($b->status === 'Pending') bg-amber-50 text-amber-700 border border-amber-200
                                    @elseif($b->status === 'Expired') bg-slate-100 text-slate-500 border border-slate-200
                                    @else bg-rose-50 text-rose-700 border border-rose-200 @endif">
                                    {{ $b->status }}
                                </span>
                            </td>
                            <td class="py-4 text-right">
                                @if($b->status === 'Pending')
                                    <a href="{{ route('pelanggan.checkout', $b->id) }}" class="inline-block px-3.5 py-1.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs shadow-xs transition">
                                        Bayar Sekarang
                                    </a>
                                @else
                                    <a href="{{ route('pelanggan.riwayat') }}" class="text-slate-500 hover:text-brand-600 font-bold text-xs">
                                        Detail →
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400">Belum ada riwayat booking pada akun Anda.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function bookingApp() {
        return {
            todayDate: '{{ now()->format('Y-m-d') }}',
            selectedDate: '{{ now()->format('Y-m-d') }}',
            selectedCourtId: {{ $lapangans->first()->id ?? 0 }},
            courtName: @json($lapangans->first()->nama_lapangan ?? 'Belum ada lapangan'),
            courtPrice: {{ (float) ($lapangans->first()->harga_sewa ?? 0) }},
            quickDays: [],
            slots: [],
            selectedSlots: [],
            loading: false,
            totalPrice: 0,

            init() {
                this.generateQuickDays();
                if (this.selectedCourtId > 0) {
                    this.fetchSlots();
                }
            },

            generateQuickDays() {
                const days = [];
                const dayNames = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
                const today = new Date();

                for (let i = 0; i < 5; i++) {
                    const d = new Date(today);
                    d.setDate(today.getDate() + i);
                    const yyyy = d.getFullYear();
                    const mm = String(d.getMonth() + 1).padStart(2, '0');
                    const dd = String(d.getDate()).padStart(2, '0');
                    const dateStr = `${yyyy}-${mm}-${dd}`;

                    days.push({
                        date: dateStr,
                        dayName: i === 0 ? 'Hari Ini' : (i === 1 ? 'Besok' : dayNames[d.getDay()]),
                        label: `${d.getDate()} ${d.toLocaleString('id-ID', { month: 'short' })}`
                    });
                }
                this.quickDays = days;
            },

            selectDate(date) {
                this.selectedDate = date;
                this.selectedSlots = [];
                this.totalPrice = 0;
                if (this.selectedCourtId > 0) this.fetchSlots();
            },

            selectCourt(courtId) {
                this.selectedCourtId = courtId;
                this.selectedSlots = [];
                this.totalPrice = 0;
                this.fetchSlots();
            },

            async fetchSlots() {
                this.loading = true;
                try {
                    const res = await fetch(`/pelanggan/api/slots?lapangan_id=${this.selectedCourtId}&date=${this.selectedDate}`);
                    const data = await res.json();
                    if (data.success) {
                        this.slots = data.slots;
                        this.courtName = data.lapangan.nama_lapangan;
                        this.courtPrice = parseFloat(data.lapangan.harga_sewa);
                    }
                } catch (e) {
                    console.error('Gagal memuat slot jadwal', e);
                } finally {
                    this.loading = false;
                }
            },

            toggleSlot(slot) {
                if (!slot.is_available) return;

                const index = this.selectedSlots.indexOf(slot.start_time);
                if (index > -1) {
                    this.selectedSlots.splice(index, 1);
                } else {
                    this.selectedSlots.push(slot.start_time);
                    this.selectedSlots.sort();
                }

                this.totalPrice = this.selectedSlots.length * this.courtPrice;
            },

            isSlotSelected(startTime) {
                return this.selectedSlots.includes(startTime);
            },

            selectedSlotsRange() {
                if (this.selectedSlots.length === 0) return '-';
                const start = this.selectedSlots[0].replace(':', '.');
                const lastHour = parseInt(this.selectedSlots[this.selectedSlots.length - 1].split(':')[0], 10) + 1;
                const end = String(lastHour).padStart(2, '0') + '.00';
                return `${start}–${end}`;
            },

            formatRupiah(num) {
                return 'Rp' + new Intl.NumberFormat('id-ID').format(num);
            }
        };
    }
</script>
@endpush
@endsection@extends('layouts.app')

@section('title', 'Pilih Jadwal Main')

@section('content')
<div class="space-y-8">
    <!-- Header Greeting (Figma Hal 3) -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Pilih jadwal main</h1>
            <p class="text-sm text-slate-500 mt-1">Ketersediaan slot diperbarui secara realtime. Selamat datang, {{ $user->nama }}.</p>
        </div>
        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl text-xs font-bold bg-brand-50 text-brand-700 border border-brand-200 self-start sm:self-auto">
            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
            Ketersediaan Realtime
        </span>
    </div>

    <!-- Booking Interface Section (Figma Halaman 3) -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-6">
        <!-- Horizontal Date Selector -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 border-b border-slate-100 pb-6">
            <div>
                <h2 class="text-base font-extrabold text-slate-900">Pilih Tanggal Main</h2>
                <p class="text-xs text-slate-500">Pilih tanggal untuk menampilkan jadwal kosong</p>
            </div>

            <div class="flex items-center gap-2 flex-wrap">
                <div id="quick-days-container" class="flex items-center gap-2 flex-wrap"></div>

                <input type="date"
                    id="booking-date-input"
                    value="{{ now()->format('Y-m-d') }}"
                    min="{{ now()->format('Y-m-d') }}"
                    class="px-3.5 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-brand-500">
            </div>
        </div>

        <!-- Court Cards (Figma Hal 3) -->
        <div>
            <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-400 mb-3">Pilihan Lapangan Badminton</label>
            @if($lapangans->count() > 0)
                <div id="court-cards-container" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($lapangans as $index => $lapangan)
                        <div data-court-id="{{ $lapangan->id }}"
                             data-court-name="{{ $lapangan->nama_lapangan }}"
                             data-court-price="{{ (float) $lapangan->harga_sewa }}"
                             onclick="selectCourt({{ $lapangan->id }})"
                             class="court-card cursor-pointer rounded-2xl border-2 p-5 transition flex flex-col justify-between {{ $index === 0 ? 'border-brand-600 bg-brand-50/25 ring-2 ring-brand-500/20 shadow-sm' : 'border-slate-200 bg-white hover:border-slate-300' }}">
                            <div>
                                <div class="flex justify-between items-start mb-2">
                                    <span class="text-xs font-semibold text-slate-500">
                                        {{ $lapangan->tipe_lantai ?? 'Karpet Vinyl' }} &middot; {{ ($lapangan->is_indoor ?? true) ? 'Indoor' : 'Outdoor' }}
                                    </span>
                                    <span class="text-xs font-bold text-emerald-600 flex items-center gap-1">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> {{ $lapangan->status }}
                                    </span>
                                </div>
                                <h3 class="font-extrabold text-slate-900 text-base leading-snug">{{ $lapangan->nama_lapangan }}</h3>
                                @if($lapangan->location)
                                    <p class="text-xs text-slate-400 mt-1 line-clamp-1">{{ $lapangan->location }}</p>
                                @endif
                            </div>
                            <div class="mt-4 pt-3 border-t border-slate-100 flex items-baseline justify-between">
                                <span class="text-[11px] text-slate-400">Tarif sewa</span>
                                <span class="text-base font-black text-brand-600">Rp{{ number_format($lapangan->harga_sewa, 0, ',', '.') }}/jam</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="rounded-2xl border border-dashed border-slate-300 p-8 text-center text-xs text-slate-500">
                    Belum ada unit lapangan berstatus Tersedia di database.
                </div>
            @endif
        </div>

        <!-- Slot Time Selector (Figma Hal 3: Putih tersedia · Abu terisi · Ungu dipilih) -->
        <div class="pt-4 border-t border-slate-100">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">
                        Slot jam &middot; <span id="active-court-title" class="text-brand-600">{{ $lapangans->first()->nama_lapangan ?? '-' }}</span>
                    </h3>
                    <p class="text-xs text-slate-500">Pilih satu atau beberapa jam bermain secara berurutan</p>
                </div>
                <div class="flex flex-wrap items-center gap-4 text-xs font-bold text-slate-600">
                    <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-md bg-white border border-slate-300"></span> Putih: tersedia</span>
                    <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-md bg-slate-200"></span> Abu: terisi</span>
                    <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-md bg-brand-600"></span> Ungu: dipilih</span>
                </div>
            </div>

            <div id="slots-loading" class="hidden py-10 text-center text-sm font-semibold text-slate-400">
                Memuat slot jadwal dari database...
            </div>

            <div id="slots-grid" class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 lg:grid-cols-8 gap-2.5"></div>
        </div>

        <!-- Ringkasan Booking (Figma Hal 3: Lapangan, Tanggal, Jam, Total, Booking Sekarang) -->
        <div class="bg-slate-50 rounded-2xl p-6 border border-slate-200 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 w-full md:w-auto">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block">Lapangan</span>
                    <span id="summary-court" class="text-sm font-extrabold text-slate-900">{{ $lapangans->first()->nama_lapangan ?? '-' }}</span>
                </div>
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block">Tanggal</span>
                    <span id="summary-date" class="text-sm font-extrabold text-slate-900">{{ now()->format('Y-m-d') }}</span>
                </div>
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block">Jam</span>
                    <span id="summary-time" class="text-sm font-extrabold text-slate-900">-</span>
                </div>
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block">Total</span>
                    <span id="summary-total" class="text-base font-black text-brand-600">Rp0</span>
                </div>
            </div>

            <form id="booking-form" method="POST" action="{{ route('pelanggan.booking.store') }}" class="w-full md:w-auto">
                @csrf
                <input type="hidden" id="form-lapangan-id" name="lapangan_id" value="{{ $lapangans->first()->id ?? '' }}">
                <input type="hidden" id="form-booking-date" name="booking_date" value="{{ now()->format('Y-m-d') }}">
                <div id="form-slots-inputs"></div>

                <button type="submit"
                    id="submit-booking-btn"
                    disabled
                    class="w-full md:w-auto px-6 py-3.5 rounded-2xl font-extrabold text-sm transition bg-slate-200 text-slate-400 cursor-not-allowed">
                    Booking Sekarang
                </button>
            </form>
        </div>
    </div>

    <!-- Riwayat Booking Terbaru (Figma Hal 5 Preview - Data Real Database) -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-6">
        <div class="flex items-center justify-between border-b border-slate-100 pb-5">
            <div>
                <h2 class="text-lg font-extrabold text-slate-900">Riwayat Booking Terbaru</h2>
                <p class="text-xs text-slate-500">Daftar transaksi pemesanan Anda</p>
            </div>
            <a href="{{ route('pelanggan.riwayat') }}" class="text-xs font-bold text-brand-600 hover:underline">
                Lihat Semua Riwayat →
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="text-xs font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                        <th class="pb-3">Lapangan</th>
                        <th class="pb-3">Jadwal</th>
                        <th class="pb-3">Total</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs font-medium">
                    @forelse($bookings->take(5) as $b)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4">
                                <span class="font-extrabold text-slate-900 block">{{ $b->lapangan->nama_lapangan ?? 'Lapangan' }}</span>
                                <span class="text-[11px] font-mono text-slate-400">{{ $b->kode_booking }}</span>
                            </td>
                            <td class="py-4 text-slate-700">
                                {{ \Carbon\Carbon::parse($b->tanggal)->translatedFormat('D, d M Y') }} &middot;
                                {{ str_replace(':', '.', substr($b->jam_mulai, 0, 5)) }}–{{ str_replace(':', '.', substr($b->jam_selesai, 0, 5)) }}
                            </td>
                            <td class="py-4 font-black text-slate-900">
                                Rp{{ number_format($b->total_harga, 0, ',', '.') }}
                            </td>
                            <td class="py-4">
                                <span class="px-3 py-1 rounded-full font-extrabold text-[10px] uppercase tracking-wider
                                    @if($b->status === 'Confirmed' || $b->status === 'Completed') bg-emerald-50 text-emerald-700 border border-emerald-200
                                    @elseif($b->status === 'Pending') bg-amber-50 text-amber-700 border border-amber-200
                                    @elseif($b->status === 'Expired') bg-slate-100 text-slate-500 border border-slate-200
                                    @else bg-rose-50 text-rose-700 border border-rose-200 @endif">
                                    {{ $b->status }}
                                </span>
                            </td>
                            <td class="py-4 text-right">
                                @if($b->status === 'Pending')
                                    <a href="{{ route('pelanggan.checkout', $b->id) }}" class="inline-block px-3.5 py-1.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs shadow-xs transition">
                                        Bayar Sekarang
                                    </a>
                                @else
                                    <a href="{{ route('pelanggan.riwayat') }}" class="text-slate-500 hover:text-brand-600 font-bold text-xs">
                                        Detail →
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400">Belum ada riwayat booking pada akun Anda.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const state = {
        selectedDate: '{{ now()->format('Y-m-d') }}',
        selectedCourtId: {{ $lapangans->first()->id ?? 0 }},
        courtName: @json($lapangans->first()->nama_lapangan ?? 'Belum ada lapangan'),
        courtPrice: {{ (float) ($lapangans->first()->harga_sewa ?? 0) }},
        slots: [],
        selectedSlots: []
    };

    function formatRupiah(num) {
        return 'Rp' + new Intl.NumberFormat('id-ID').format(num);
    }

    function renderQuickDays() {
        const container = document.getElementById('quick-days-container');
        if (!container) return;

        const dayNames = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        const today = new Date();
        let html = '';

        for (let i = 0; i < 5; i++) {
            const d = new Date(today);
            d.setDate(today.getDate() + i);
            const yyyy = d.getFullYear();
            const mm = String(d.getMonth() + 1).padStart(2, '0');
            const dd = String(d.getDate()).padStart(2, '0');
            const dateStr = `${yyyy}-${mm}-${dd}`;
            const dayName = i === 0 ? 'Hari Ini' : (i === 1 ? 'Besok' : dayNames[d.getDay()]);
            const label = `${d.getDate()} ${monthNames[d.getMonth()]}`;
            const isActive = state.selectedDate === dateStr;

            const btnClass = isActive
                ? 'bg-brand-600 text-white shadow-md shadow-brand-500/25 ring-2 ring-brand-400'
                : 'bg-slate-50 hover:bg-slate-100 text-slate-700 border border-slate-200';

            html += `
                <button type="button" onclick="selectDate('${dateStr}')"
                    class="px-4 py-2 rounded-2xl text-xs font-bold transition flex flex-col items-center min-w-[76px] ${btnClass}">
                    <span class="text-[10px] uppercase font-semibold opacity-80">${dayName}</span>
                    <span class="text-sm font-extrabold">${label}</span>
                </button>
            `;
        }

        container.innerHTML = html;
    }

    function selectDate(dateStr) {
        state.selectedDate = dateStr;
        state.selectedSlots = [];
        document.getElementById('booking-date-input').value = dateStr;
        document.getElementById('form-booking-date').value = dateStr;
        document.getElementById('summary-date').textContent = dateStr;
        renderQuickDays();
        updateSummary();
        if (state.selectedCourtId > 0) {
            fetchSlots();
        }
    }

    function selectCourt(courtId) {
        state.selectedCourtId = courtId;
        state.selectedSlots = [];
        document.getElementById('form-lapangan-id').value = courtId;

        document.querySelectorAll('.court-card').forEach(card => {
            const id = parseInt(card.dataset.courtId, 10);
            if (id === courtId) {
                card.className = 'court-card cursor-pointer rounded-2xl border-2 p-5 transition flex flex-col justify-between border-brand-600 bg-brand-50/25 ring-2 ring-brand-500/20 shadow-sm';
                state.courtName = card.dataset.courtName;
                state.courtPrice = parseFloat(card.dataset.courtPrice);
            } else {
                card.className = 'court-card cursor-pointer rounded-2xl border-2 p-5 transition flex flex-col justify-between border-slate-200 bg-white hover:border-slate-300';
            }
        });

        document.getElementById('active-court-title').textContent = state.courtName;
        document.getElementById('summary-court').textContent = state.courtName;
        updateSummary();
        fetchSlots();
    }

    async function fetchSlots() {
        const loadingEl = document.getElementById('slots-loading');
        const gridEl = document.getElementById('slots-grid');
        loadingEl.classList.remove('hidden');
        gridEl.innerHTML = '';

        try {
            const res = await fetch(`/pelanggan/api/slots?lapangan_id=${state.selectedCourtId}&date=${state.selectedDate}`);
            const data = await res.json();
            if (data.success) {
                state.slots = data.slots;
                state.courtName = data.lapangan.nama_lapangan;
                state.courtPrice = parseFloat(data.lapangan.harga_sewa);
                document.getElementById('active-court-title').textContent = state.courtName;
                document.getElementById('summary-court').textContent = state.courtName;
                renderSlots();
            }
        } catch (err) {
            gridEl.innerHTML = '<div class="col-span-full py-6 text-center text-xs text-rose-500">Gagal memuat jadwal slot.</div>';
        } finally {
            loadingEl.classList.add('hidden');
        }
    }

    function renderSlots() {
        const gridEl = document.getElementById('slots-grid');
        if (!state.slots || state.slots.length === 0) {
            gridEl.innerHTML = '<div class="col-span-full py-6 text-center text-xs text-slate-400">Tidak ada slot jadwal tersedia.</div>';
            return;
        }

        gridEl.innerHTML = state.slots.map(slot => {
            const selected = state.selectedSlots.includes(slot.start_time);
            let btnClass = '';
            if (selected) {
                btnClass = 'bg-brand-600 text-white shadow-md shadow-brand-500/25 ring-2 ring-brand-400';
            } else if (slot.is_available) {
                btnClass = 'bg-white text-slate-800 border border-slate-200 hover:border-brand-500 hover:bg-brand-50/20';
            } else {
                btnClass = 'bg-slate-200/70 text-slate-400 border border-slate-200 cursor-not-allowed';
            }

            return `
                <button type="button"
                    ${slot.is_available ? `onclick="toggleSlot('${slot.start_time}')"` : 'disabled'}
                    class="p-3 rounded-2xl text-center font-bold text-xs transition flex flex-col items-center justify-center gap-0.5 ${btnClass}">
                    <span class="font-extrabold text-sm">${slot.display}</span>
                    <span class="text-[10px] opacity-80">${slot.status}</span>
                </button>
            `;
        }).join('');
    }

    function toggleSlot(startTime) {
        const idx = state.selectedSlots.indexOf(startTime);
        if (idx > -1) {
            state.selectedSlots.splice(idx, 1);
        } else {
            state.selectedSlots.push(startTime);
            state.selectedSlots.sort();
        }
        renderSlots();
        updateSummary();
    }

    function updateSummary() {
        const timeEl = document.getElementById('summary-time');
        const totalEl = document.getElementById('summary-total');
        const inputsEl = document.getElementById('form-slots-inputs');
        const submitBtn = document.getElementById('submit-booking-btn');

        if (state.selectedSlots.length === 0) {
            timeEl.textContent = '-';
            totalEl.textContent = 'Rp0';
            inputsEl.innerHTML = '';
            submitBtn.disabled = true;
            submitBtn.className = 'w-full md:w-auto px-6 py-3.5 rounded-2xl font-extrabold text-sm transition bg-slate-200 text-slate-400 cursor-not-allowed';
            return;
        }

        const start = state.selectedSlots[0].replace(':', '.');
        const lastHour = parseInt(state.selectedSlots[state.selectedSlots.length - 1].split(':')[0], 10) + 1;
        const end = String(lastHour).padStart(2, '0') + '.00';
        const total = state.selectedSlots.length * state.courtPrice;

        timeEl.textContent = `${start}–${end}`;
        totalEl.textContent = formatRupiah(total);
        inputsEl.innerHTML = state.selectedSlots.map(s => `<input type="hidden" name="slots[]" value="${s}">`).join('');
        submitBtn.disabled = false;
        submitBtn.className = 'w-full md:w-auto px-6 py-3.5 rounded-2xl font-extrabold text-sm transition bg-brand-600 hover:bg-brand-700 text-white shadow-lg shadow-brand-500/25 cursor-pointer';
    }

    document.addEventListener('DOMContentLoaded', () => {
        const dateInput = document.getElementById('booking-date-input');
        if (dateInput) {
            dateInput.addEventListener('change', (e) => selectDate(e.target.value));
        }
        renderQuickDays();
        if (state.selectedCourtId > 0) {
            fetchSlots();
        }
    });
</script>
@endpush
@endsection