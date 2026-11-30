@extends('layouts.app')

@section('title', 'Notifikasi')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Notifikasi</h1>
            <p class="text-sm text-slate-500 mt-1">Pemberitahuan resmi terkait status booking, pembayaran, dan jadwal lapangan.</p>
        </div>

        @if($notifikasis->where('is_read', false)->count() > 0)
            <form method="POST" action="{{ route('pelanggan.notifikasi.readAll') }}">
                @csrf
                <button type="submit"
                        class="px-4 py-2 rounded-2xl bg-white hover:bg-slate-50 text-brand-700 border border-slate-200 text-xs font-extrabold shadow-xs transition cursor-pointer">
                    Tandai Semua Dibaca
                </button>
            </form>
        @endif
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-xs divide-y divide-slate-100 overflow-hidden">
        @forelse($notifikasis as $n)
            @php
                $tipe = $n->tipe_status ?? 'info';
                $badgeClass = match ($tipe) {
                    'success' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                    'warning' => 'bg-amber-50 text-amber-700 border-amber-200',
                    'danger', 'error' => 'bg-rose-50 text-rose-700 border-rose-200',
                    default => 'bg-brand-50 text-brand-700 border-brand-200',
                };
            @endphp

            <div class="p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 transition {{ $n->is_read ? 'bg-white' : 'bg-brand-50/25' }}">
                <div class="space-y-1.5 min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider border {{ $badgeClass }}">
                            {{ $tipe }}
                        </span>
                        @if(!$n->is_read)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-rose-500 text-white">
                                Baru
                            </span>
                        @endif
                        <span class="text-[11px] text-slate-400">
                            {{ $n->created_at ? $n->created_at->diffForHumans() : '' }}
                        </span>
                    </div>

                    <h2 class="text-sm font-extrabold text-slate-900">{{ $n->judul }}</h2>
                    <p class="text-xs text-slate-600 leading-relaxed">{{ $n->pesan }}</p>
                </div>

                @if(!empty($n->link))
                    <div class="shrink-0">
                        <a href="{{ $n->link }}"
                           class="inline-block px-4 py-2 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold transition">
                            Lihat Detail →
                        </a>
                    </div>
                @endif
            </div>
        @empty
            <div class="p-10 text-center text-xs text-slate-400">
                Belum ada notifikasi pada akun Anda.
            </div>
        @endforelse
    </div>

    @if(method_exists($notifikasis, 'links'))
        <div>
            {{ $notifikasis->links() }}
        </div>
    @endif
</div>
@endsection