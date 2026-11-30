<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Notifikasi;
use App\Models\Pembayaran;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RiwayatController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $tab = $request->query('tab', 'semua');

        // Auto-expire booking Pending yang lewat batas_bayar
        $expiredIds = Booking::where('status', 'Pending')
            ->where('batas_bayar', '<=', now())
            ->pluck('id');

        if ($expiredIds->isNotEmpty()) {
            Booking::whereIn('id', $expiredIds)->update(['status' => 'Expired']);
            Pembayaran::whereIn('id_booking', $expiredIds)
                ->where('status', 'Pending')
                ->update(['status' => 'Expired']);
        }

        $query = Booking::with(['lapangan', 'pembayaran'])
            ->where('id_pelanggan', $user->id);

        if ($tab === 'aktif') {
            $query->whereIn('status', ['Pending', 'Confirmed']);
        } elseif ($tab === 'selesai') {
            $query->whereIn('status', ['Completed', 'Cancelled', 'Expired']);
        }

        $bookings = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('pelanggan.riwayat', compact('bookings', 'tab', 'user'));
    }

    public function cancel(Request $request, $id)
    {
        $request->validate([
            'reason' => 'required|string|max:255',
        ], [
            'reason.required' => 'Wajib memberikan alasan pembatalan.',
        ]);

        $booking = Booking::with('lapangan')->findOrFail($id);

        if ((int) $booking->id_pelanggan !== (int) Auth::id()) {
            abort(403, 'Akses tidak diizinkan.');
        }

        if (!in_array($booking->status, ['Pending', 'Confirmed'])) {
            return back()->with('error', 'Pesanan dengan status ini tidak dapat dibatalkan.');
        }

        $tanggal = $booking->tanggal instanceof Carbon
            ? $booking->tanggal->format('Y-m-d')
            : Carbon::parse($booking->tanggal)->format('Y-m-d');

        $scheduledDateTime = Carbon::parse($tanggal . ' ' . $booking->jam_mulai);
        $diffHours = now()->diffInHours($scheduledDateTime, false);

        if ($diffHours < 2) {
            return back()->with('error', 'Pembatalan gagal! Pembatalan hanya dapat dilakukan minimal 2 jam sebelum jadwal main.');
        }

        $booking->update([
            'status' => 'Cancelled',
            'catatan' => ($booking->catatan ? $booking->catatan . ' | ' : '') . 'Dibatalkan Pelanggan: ' . $request->reason,
        ]);

        Pembayaran::where('id_booking', $booking->id)
            ->whereIn('status', ['Pending', 'Menunggu Verifikasi'])
            ->update(['status' => 'Expired']);

        Notifikasi::kirim(
            $booking->id_pelanggan,
            'Pesanan Dibatalkan',
            "Pesanan {$booking->kode_booking} telah dibatalkan. Alasan: {$request->reason}.",
            'warning',
            route('pelanggan.riwayat'),
            $booking->id
        );

        if ($booking->lapangan && $booking->lapangan->id_pengelola) {
            Notifikasi::kirim(
                $booking->lapangan->id_pengelola,
                'Pembatalan Booking',
                "Pelanggan membatalkan pesanan {$booking->kode_booking}. Alasan: {$request->reason}.",
                'warning',
                route('pengelola.laporan'),
                $booking->id
            );
        }

        return back()->with('success', 'Pesanan berhasil dibatalkan.');
    }
}