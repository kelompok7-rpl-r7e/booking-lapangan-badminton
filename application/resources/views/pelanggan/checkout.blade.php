@extends('layouts.app')

@section('title', 'Selesaikan Pembayaran')

@section('content')
@php
    $tglObj = !empty($booking->tanggal)
        ? ($booking->tanggal instanceof \Carbon\Carbon ? $booking->tanggal : \Carbon\Carbon::parse($booking->tanggal))
        : null;
    $jamMulai = str_replace(':', '.', substr($booking->jam_mulai ?? '00:00:00', 0, 5));
    $jamSelesai = str_replace(':', '.', substr($booking->jam_selesai ?? '00:00:00', 0, 5));
    $durasi = $booking->total_durasi ?? 1;
    $namaLapangan = $booking->lapangan->nama_lapangan ?? 'Lapangan Badminton';
    $statusBayar = $booking->pembayaran->status ?? ($booking->status ?? 'Pending');
    $totalTagihan = (float) ($booking->total_harga ?? 0);

    // Hitung sisa waktu pembayaran (default 15 menit dari created_at jika expired_at kosong)
    $deadline = !empty($booking->expired_at)
        ? \Carbon\Carbon::parse($booking->expired_at)
        : (!empty($booking->created_at) ? \Carbon\Carbon::parse($booking->created_at)->addMinutes(15) : now()->addMinutes(15));
    $remainingSeconds = max(0, now()->diffInSeconds($deadline, false));

    // Nomor referensi unik berbasis ID booking
    $paddedId = str_pad((string) ($booking->id ?? 1), 6, '0', STR_PAD_LEFT);
@endphp

<div class="max-w-5xl mx-auto space-y-6">
    <!-- Header & Countdown Timer -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <a href="{{ route('pelanggan.riwayat') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-brand-600 transition mb-2">
                &larr; Kembali ke Riwayat Pesanan
            </a>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Selesaikan Pembayaran</h1>
            <p class="text-xs text-slate-500 mt-1">
                Kode Pemesanan: <span class="font-mono font-extrabold text-slate-800">{{ $booking->kode_booking ?? '-' }}</span>
            </p>
        </div>

        <div class="inline-flex items-center gap-3 bg-white border border-slate-200 rounded-2xl px-4 py-3 shadow-xs self-start sm:self-auto">
            <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-black text-sm">
                &#9201;
            </div>
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Batas Waktu Bayar</span>
                <span id="countdown-timer" data-seconds="{{ $remainingSeconds }}" class="font-mono text-lg font-black text-slate-900">
                    {{ str_pad((string) floor($remainingSeconds / 60), 2, '0', STR_PAD_LEFT) }} : {{ str_pad((string) ($remainingSeconds % 60), 2, '0', STR_PAD_LEFT) }}
                </span>
            </div>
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

    @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold space-y-1">
            @foreach($errors->all() as $err)
                <div>&bull; {{ $err }}</div>
            @endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Kolom Kiri: Ringkasan Pesanan -->
        <div class="lg:col-span-5 bg-white rounded-3xl p-6 sm:p-7 border border-slate-200 shadow-xs space-y-5">
            <h2 class="text-base font-extrabold text-slate-900">Ringkasan Pesanan</h2>

            <div class="space-y-3.5 text-xs border-b border-slate-100 pb-5">
                <div class="flex items-center justify-between gap-4">
                    <span class="text-slate-400 font-semibold">Unit Lapangan</span>
                    <span class="font-extrabold text-slate-900 text-right">{{ $namaLapangan }}</span>
                </div>

                <div class="flex items-center justify-between gap-4">
                    <span class="text-slate-400 font-semibold">Tanggal Main</span>
                    <span class="font-extrabold text-slate-900 text-right">{{ $tglObj ? $tglObj->translatedFormat('D, d M Y') : '-' }}</span>
                </div>

                <div class="flex items-center justify-between gap-4">
                    <span class="text-slate-400 font-semibold">Jam Main</span>
                    <span class="font-extrabold text-slate-900 text-right">{{ $jamMulai }}–{{ $jamSelesai }} ({{ $durasi }} Jam)</span>
                </div>

                <div class="flex items-center justify-between gap-4">
                    <span class="text-slate-400 font-semibold">Status Pembayaran</span>
                    <span class="font-extrabold text-amber-600 text-right">{{ $statusBayar }}</span>
                </div>
            </div>

            <div class="flex items-center justify-between pt-1">
                <span class="text-sm font-extrabold text-slate-900">Total Tagihan</span>
                <span class="text-2xl font-black text-brand-600">Rp{{ number_format($totalTagihan, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Kolom Kanan: Pilih Metode & Fitur Saluran Pembayaran -->
        <div class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-7 border border-slate-200 shadow-xs space-y-6">
            <div>
                <h2 class="text-base font-extrabold text-slate-900">Pilih Metode Pembayaran</h2>
                <p class="text-xs text-slate-500 mt-0.5">Pilih saluran pembayaran di bawah untuk menampilkan instruksi dan fitur transaksi.</p>
            </div>

            <!-- 2 Mode Ringkas (Sinkron dengan Dropdown Saluran) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <button type="button" id="btn-mode-manual" onclick="pilihSaluran('manual')"
                        class="text-left p-4 rounded-2xl border-2 border-brand-600 bg-brand-50/30 transition cursor-pointer">
                    <span class="text-xs font-extrabold text-brand-700 block">Transfer / Bukti Bayar</span>
                    <span class="text-[11px] text-slate-500 block mt-0.5">Transfer Bank &amp; Upload Struk</span>
                </button>

                <button type="button" id="btn-mode-instan" onclick="pilihSaluran('va')"
                        class="text-left p-4 rounded-2xl border border-slate-200 hover:border-slate-300 bg-white transition cursor-pointer">
                    <span class="text-xs font-extrabold text-slate-800 block">Konfirmasi Instan</span>
                    <span class="text-[11px] text-slate-500 block mt-0.5">Virtual Account / E-Wallet &amp; QRIS</span>
                </button>
            </div>

            <!-- Dropdown Saluran Pembayaran -->
            <div class="space-y-2">
                <label for="saluran_pembayaran" class="text-xs font-extrabold text-slate-800 block">
                    Saluran Pembayaran
                </label>
                <select id="saluran_pembayaran" onchange="pilihSaluran(this.value)"
                        class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-xs font-bold text-slate-800 focus:border-brand-600 focus:outline-none">
                    <option value="manual" selected>Transfer Manual (Bank)</option>
                    <option value="va">Virtual Account</option>
                    <option value="ewallet">E-Wallet / QRIS</option>
                </select>
            </div>

            <!-- ========================================================= -->
            <!-- FITUR 1: TRANSFER MANUAL (BANK)                           -->
            <!-- ========================================================= -->
            <div id="panel-manual" class="space-y-5">
                <form method="POST" action="{{ route('pelanggan.checkout.transfer', $booking->id) }}" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    <input type="hidden" name="metode_pembayaran" value="Transfer Manual (Bank)">
                    <input type="hidden" name="saluran_pembayaran" id="input-bank-tujuan" value="BCA - 1234567890">

                    <!-- Pilihan Rekening Bank Tujuan -->
                    <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-4 space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-extrabold text-slate-800">Rekening Tujuan Transfer</span>
                            <div class="inline-flex rounded-xl bg-white border border-slate-200 p-0.5 text-[11px] font-bold">
                                <button type="button" onclick="gantiRekeningBank('BCA', '1234567890', this)"
                                        class="bank-pill px-2.5 py-1 rounded-lg bg-brand-600 text-white cursor-pointer">BCA</button>
                                <button type="button" onclick="gantiRekeningBank('Mandiri', '1370012345678', this)"
                                        class="bank-pill px-2.5 py-1 rounded-lg text-slate-600 hover:text-slate-900 cursor-pointer">Mandiri</button>
                                <button type="button" onclick="gantiRekeningBank('BRI', '034101000123567', this)"
                                        class="bank-pill px-2.5 py-1 rounded-lg text-slate-600 hover:text-slate-900 cursor-pointer">BRI</button>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 bg-white rounded-xl p-3.5 border border-slate-200">
                            <div>
                                <span id="label-bank-nama" class="text-[11px] font-bold text-slate-400 block">Bank BCA &bull; a.n. Pengelola Lapangan Badminton</span>
                                <span id="label-bank-norek" class="font-mono text-base font-black text-slate-900 tracking-wide">1234567890</span>
                            </div>
                            <button type="button" onclick="salinTeks(document.getElementById('label-bank-norek').innerText, this)"
                                    class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-extrabold transition cursor-pointer">
                                Salin No. Rekening
                            </button>
                        </div>

                        <div class="flex items-center justify-between text-xs pt-1">
                            <span class="text-slate-500">Nominal Transfer Tepat:</span>
                            <div class="flex items-center gap-2">
                                <span class="font-black text-brand-600">Rp{{ number_format($totalTagihan, 0, ',', '.') }}</span>
                                <button type="button" onclick="salinTeks('{{ (int) $totalTagihan }}', this)"
                                        class="text-[11px] font-bold text-slate-500 hover:text-brand-600 underline cursor-pointer">
                                    Salin Nominal
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Nama Pengirim (Opsional) -->
                    <div class="space-y-1.5">
                        <label for="nama_pengirim" class="text-xs font-bold text-slate-700 block">Nama Pemilik Rekening Pengirim</label>
                        <input type="text" id="nama_pengirim" name="nama_pengirim" value="{{ auth()->user()->name ?? '' }}"
                               placeholder="Contoh: Muhammad Rafi Baihaqi"
                               class="w-full rounded-2xl border border-slate-200 px-4 py-2.5 text-xs font-medium text-slate-800 focus:border-brand-600 focus:outline-none">
                    </div>

                    <!-- Upload Bukti Transfer -->
                    <div class="space-y-1.5">
                        <label for="bukti_bayar" class="text-xs font-bold text-slate-700 block">Unggah Bukti Transfer (JPG, PNG, atau PDF)</label>
                        <label for="bukti_bayar"
                               class="flex flex-col items-center justify-center rounded-2xl border-2 border-dashed border-slate-300 hover:border-brand-500 bg-slate-50/50 p-5 text-center cursor-pointer transition">
                            <span class="text-xs font-extrabold text-brand-600">Klik untuk pilih file bukti transfer</span>
                            <span id="nama-file-preview" class="text-[11px] text-slate-400 mt-1">Format JPG, PNG, atau PDF (Maks. 2MB)</span>
                            <input type="file" id="bukti_bayar" name="bukti_bayar" accept=".jpg,.jpeg,.png,.pdf" required
                                   onchange="previewNamaFile(this)" class="hidden">
                        </label>
                    </div>

                    <button type="submit"
                            class="w-full py-3.5 px-5 rounded-2xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-extrabold tracking-wide shadow-xs transition cursor-pointer">
                        Kirim Bukti Pembayaran
                    </button>
                </form>
            </div>

            <!-- ========================================================= -->
            <!-- FITUR 2: VIRTUAL ACCOUNT                                  -->
            <!-- ========================================================= -->
            <div id="panel-va" class="hidden space-y-5">
                <form method="POST" action="{{ route('pelanggan.checkout.online', $booking->id) }}" class="space-y-5">
                    @csrf
                    <input type="hidden" name="metode_pembayaran" value="Virtual Account">
                    <input type="hidden" name="saluran_pembayaran" id="input-va-bank" value="BCA Virtual Account">

                    <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-4 space-y-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="text-xs font-extrabold text-slate-800">Pilih Bank Virtual Account</span>
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-extrabold">
                                Verifikasi Otomatis
                            </span>
                        </div>

                        <!-- Pilihan Bank VA -->
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                            <button type="button" onclick="pilihBankVA('BCA Virtual Account', '88010{{ $paddedId }}', this)"
                                    class="va-pill p-2.5 rounded-xl border-2 border-brand-600 bg-white text-xs font-extrabold text-brand-700 cursor-pointer">
                                BCA VA
                            </button>
                            <button type="button" onclick="pilihBankVA('Mandiri Virtual Account', '89022{{ $paddedId }}', this)"
                                    class="va-pill p-2.5 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-700 hover:border-slate-300 cursor-pointer">
                                Mandiri VA
                            </button>
                            <button type="button" onclick="pilihBankVA('BNI Virtual Account', '88080{{ $paddedId }}', this)"
                                    class="va-pill p-2.5 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-700 hover:border-slate-300 cursor-pointer">
                                BNI VA
                            </button>
                            <button type="button" onclick="pilihBankVA('BRI Virtual Account', '26215{{ $paddedId }}', this)"
                                    class="va-pill p-2.5 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-700 hover:border-slate-300 cursor-pointer">
                                BRI VA
                            </button>
                        </div>

                        <!-- Nomor Virtual Account -->
                        <div class="bg-white rounded-2xl p-4 border border-slate-200 flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <span id="label-va-nama" class="text-[11px] font-bold text-slate-400 block">BCA Virtual Account</span>
                                <span id="label-va-nomor" class="font-mono text-lg font-black text-slate-900 tracking-wider">88010{{ $paddedId }}</span>
                            </div>
                            <button type="button" onclick="salinTeks(document.getElementById('label-va-nomor').innerText, this)"
                                    class="px-3.5 py-2 rounded-xl bg-brand-50 hover:bg-brand-100 text-brand-700 text-[11px] font-extrabold transition cursor-pointer">
                                Salin Nomor VA
                            </button>
                        </div>

                        <!-- Panduan Singkat VA -->
                        <div class="text-[11px] text-slate-600 space-y-1 bg-white/80 rounded-xl p-3 border border-slate-100">
                            <div class="font-extrabold text-slate-800">Langkah Pembayaran Virtual Account:</div>
                            <div>1. Salin nomor Virtual Account di atas dan buka aplikasi m-Banking atau ATM.</div>
                            <div>2. Pilih menu <strong>Transfer &rarr; Virtual Account</strong> lalu masukkan nomor VA.</div>
                            <div>3. Pastikan nominal tagihan sesuai (<strong>Rp{{ number_format($totalTagihan, 0, ',', '.') }}</strong>) lalu klik tombol konfirmasi di bawah.</div>
                        </div>
                    </div>

                    <button type="submit"
                            class="w-full py-3.5 px-5 rounded-2xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-extrabold tracking-wide shadow-xs transition cursor-pointer">
                        Bayar &amp; Konfirmasi Virtual Account
                    </button>
                </form>
            </div>

            <!-- ========================================================= -->
            <!-- FITUR 3: E-WALLET / QRIS                                  -->
            <!-- ========================================================= -->
            <div id="panel-ewallet" class="hidden space-y-5">
                <form method="POST" action="{{ route('pelanggan.checkout.online', $booking->id) }}" class="space-y-5">
                    @csrf
                    <input type="hidden" name="metode_pembayaran" value="E-Wallet / QRIS">
                    <input type="hidden" name="saluran_pembayaran" id="input-ewallet-provider" value="QRIS">

                    <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-4 space-y-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="text-xs font-extrabold text-slate-800">Pilih Dompet Digital / QRIS</span>
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-brand-50 text-brand-700 border border-brand-200 text-[10px] font-extrabold">
                                Scan &amp; Bayar Instan
                            </span>
                        </div>

                        <!-- Pilihan Provider E-Wallet -->
                        <div class="flex flex-wrap gap-2">
                            @foreach(['QRIS', 'GoPay', 'OVO', 'DANA', 'ShopeePay'] as $idx => $provider)
                                <button type="button" onclick="pilihEwallet('{{ $provider }}', this)"
                                        class="ewallet-pill px-3.5 py-2 rounded-xl text-xs transition cursor-pointer {{ $idx === 0 ? 'border-2 border-brand-600 bg-white font-extrabold text-brand-700' : 'border border-slate-200 bg-white font-bold text-slate-700 hover:border-slate-300' }}">
                                    {{ $provider }}
                                </button>
                            @endforeach
                        </div>

                        <!-- Kartu Kode QRIS / E-Wallet -->
                        <div class="bg-white rounded-2xl p-5 border border-slate-200 flex flex-col sm:flex-row items-center gap-5">
                            <!-- Simulasi Visual QR Code SVG -->
                            <div class="p-3 rounded-2xl border border-slate-200 bg-white shrink-0">
                                <svg class="w-32 h-32 text-slate-900" viewBox="0 0 100 100" fill="currentColor" aria-label="Kode QRIS Pembayaran">
                                    <rect x="8" y="8" width="26" height="26" rx="3" fill="none" stroke="currentColor" stroke-width="5"/>
                                    <rect x="15" y="15" width="12" height="12"/>
                                    <rect x="66" y="8" width="26" height="26" rx="3" fill="none" stroke="currentColor" stroke-width="5"/>
                                    <rect x="73" y="15" width="12" height="12"/>
                                    <rect x="8" y="66" width="26" height="26" rx="3" fill="none" stroke="currentColor" stroke-width="5"/>
                                    <rect x="15" y="73" width="12" height="12"/>
                                    <rect x="42" y="10" width="6" height="6"/><rect x="52" y="16" width="6" height="12"/>
                                    <rect x="42" y="28" width="6" height="10"/><rect x="10" y="42" width="12" height="6"/>
                                    <rect x="28" y="42" width="14" height="6"/><rect x="48" y="42" width="10" height="10"/>
                                    <rect x="64" y="42" width="12" height="6"/><rect x="82" y="42" width="10" height="12"/>
                                    <rect x="42" y="58" width="6" height="14"/><rect x="54" y="62" width="12" height="6"/>
                                    <rect x="72" y="60" width="8" height="14"/><rect x="84" y="66" width="8" height="8"/>
                                    <rect x="44" y="80" width="14" height="6"/><rect x="64" y="82" width="10" height="10"/>
                                    <rect x="80" y="82" width="12" height="10"/>
                                </svg>
                            </div>

                            <div class="space-y-2 text-center sm:text-left">
                                <span id="label-ewallet-judul" class="text-xs font-extrabold text-slate-900 block">Pembayaran via QRIS</span>
                                <p class="text-[11px] text-slate-500 leading-relaxed">
                                    Scan kode QR di samping menggunakan aplikasi <strong id="label-ewallet-app">QRIS / m-Banking / E-Wallet</strong> Anda, lalu selesaikan pembayaran sebesar:
                                </p>
                                <div class="text-lg font-black text-brand-600">
                                    Rp{{ number_format($totalTagihan, 0, ',', '.') }}
                                </div>
                                <span class="font-mono text-[10px] text-slate-400 block">Ref: QR-{{ $booking->kode_booking ?? $paddedId }}</span>
                            </div>
                        </div>
                    </div>

                    <button type="submit"
                            class="w-full py-3.5 px-5 rounded-2xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-extrabold tracking-wide shadow-xs transition cursor-pointer">
                        Selesaikan Pembayaran E-Wallet / QRIS
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function pilihSaluran(tipe) {
        const select = document.getElementById('saluran_pembayaran');
        if (select && select.value !== tipe) {
            select.value = tipe;
        }

        const panels = {
            manual: document.getElementById('panel-manual'),
            va: document.getElementById('panel-va'),
            ewallet: document.getElementById('panel-ewallet')
        };

        Object.keys(panels).forEach(key => {
            if (panels[key]) {
                panels[key].classList.toggle('hidden', key !== tipe);
            }
        });

        // Sinkronkan highlight tombol mode di bagian atas
        const btnManual = document.getElementById('btn-mode-manual');
        const btnInstan = document.getElementById('btn-mode-instan');
        if (btnManual && btnInstan) {
            if (tipe === 'manual') {
                btnManual.className = 'text-left p-4 rounded-2xl border-2 border-brand-600 bg-brand-50/30 transition cursor-pointer';
                btnManual.querySelector('span:first-child').className = 'text-xs font-extrabold text-brand-700 block';
                btnInstan.className = 'text-left p-4 rounded-2xl border border-slate-200 hover:border-slate-300 bg-white transition cursor-pointer';
                btnInstan.querySelector('span:first-child').className = 'text-xs font-extrabold text-slate-800 block';
            } else {
                btnInstan.className = 'text-left p-4 rounded-2xl border-2 border-brand-600 bg-brand-50/30 transition cursor-pointer';
                btnInstan.querySelector('span:first-child').className = 'text-xs font-extrabold text-brand-700 block';
                btnManual.className = 'text-left p-4 rounded-2xl border border-slate-200 hover:border-slate-300 bg-white transition cursor-pointer';
                btnManual.querySelector('span:first-child').className = 'text-xs font-extrabold text-slate-800 block';
            }
        }
    }

    function gantiRekeningBank(namaBank, noRek, btn) {
        document.getElementById('label-bank-nama').innerText = 'Bank ' + namaBank + ' • a.n. Pengelola Lapangan Badminton';
        document.getElementById('label-bank-norek').innerText = noRek;
        document.getElementById('input-bank-tujuan').value = namaBank + ' - ' + noRek;

        document.querySelectorAll('.bank-pill').forEach(el => {
            el.className = 'bank-pill px-2.5 py-1 rounded-lg text-slate-600 hover:text-slate-900 cursor-pointer';
        });
        btn.className = 'bank-pill px-2.5 py-1 rounded-lg bg-brand-600 text-white cursor-pointer';
    }

    function pilihBankVA(namaVA, nomorVA, btn) {
        document.getElementById('label-va-nama').innerText = namaVA;
        document.getElementById('label-va-nomor').innerText = nomorVA;
        document.getElementById('input-va-bank').value = namaVA;

        document.querySelectorAll('.va-pill').forEach(el => {
            el.className = 'va-pill p-2.5 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-700 hover:border-slate-300 cursor-pointer';
        });
        btn.className = 'va-pill p-2.5 rounded-xl border-2 border-brand-600 bg-white text-xs font-extrabold text-brand-700 cursor-pointer';
    }

    function pilihEwallet(provider, btn) {
        document.getElementById('input-ewallet-provider').value = provider;
        document.getElementById('label-ewallet-judul').innerText = 'Pembayaran via ' + provider;
        document.getElementById('label-ewallet-app').innerText = provider === 'QRIS' ? 'QRIS / m-Banking / E-Wallet' : 'aplikasi ' + provider;

        document.querySelectorAll('.ewallet-pill').forEach(el => {
            el.className = 'ewallet-pill px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-700 hover:border-slate-300 transition cursor-pointer';
        });
        btn.className = 'ewallet-pill px-3.5 py-2 rounded-xl border-2 border-brand-600 bg-white text-xs font-extrabold text-brand-700 transition cursor-pointer';
    }

    function previewNamaFile(input) {
        const label = document.getElementById('nama-file-preview');
        if (input.files && input.files[0]) {
            const file = input.files[0];
            const sizeKB = Math.round(file.size / 1024);
            label.innerText = 'File terpilih: ' + file.name + ' (' + sizeKB + ' KB)';
            label.className = 'text-[11px] font-bold text-emerald-700 mt-1';
        }
    }

    function salinTeks(teks, btn) {
        navigator.clipboard.writeText(teks.trim()).then(() => {
            const asli = btn.innerText;
            btn.innerText = 'Tersalin!';
            setTimeout(() => { btn.innerText = asli; }, 1500);
        });
    }

    // Countdown timer mundur
    (function () {
        const el = document.getElementById('countdown-timer');
        if (!el) return;
        let sisa = parseInt(el.dataset.seconds || '0', 10);
        setInterval(() => {
            if (sisa <= 0) return;
            sisa -= 1;
            const m = String(Math.floor(sisa / 60)).padStart(2, '0');
            const s = String(sisa % 60).padStart(2, '0');
            el.innerText = m + ' : ' + s;
        }, 1000);
    })();
</script>
@endsection