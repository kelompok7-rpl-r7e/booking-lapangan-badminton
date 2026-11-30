<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Lapangan;
use App\Models\Notifikasi;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerifikasiController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $lapanganIds = Lapangan::where('id_pengelola', $user->id)->pluck('id');

        $bookings = Booking::with(['lapangan', 'pelanggan', 'pembayaran'])
            ->whereIn('id_lapangan', $lapanganIds)
            ->where(function ($query) {
                $query->whereHas('pembayaran', function ($q) {
                    $q->where('status', 'Menunggu Verifikasi')
                      ->orWhereNotNull('bukti_bayar');
                })->orWhere('status', 'Pending');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('pengelola.verifikasi', compact('user', 'bookings'));
    }

    public function approve($id)
    {
        $user = Auth::user();
        $lapanganIds = Lapangan::where('id_pengelola', $user->id)->pluck('id');

        $booking = Booking::with(['lapangan', 'pembayaran'])
            ->whereIn('id_lapangan', $lapanganIds)
            ->findOrFail($id);

        $booking->update(['status' => 'Confirmed']);

        if ($booking->pembayaran) {
            $booking->pembayaran->update([
                'status' => 'Terverifikasi',
                'verified_by' => $user->id,
                'verified_at' => now(),
            ]);
        } else {
            Pembayaran::where('id_booking', $booking->id)->update([
                'status' => 'Terverifikasi',
                'verified_by' => $user->id,
                'verified_at' => now(),
            ]);
        }

        $idPelanggan = $booking->id_pelanggan ?? $booking->id_user ?? null;
        if ($idPelanggan) {
            Notifikasi::create([
                'id_user' => $idPelanggan,
                'judul' => 'Pembayaran Terverifikasi',
                'pesan' => 'Pembayaran untuk pesanan ' . ($booking->kode_booking ?? '-') . ' telah diverifikasi oleh pengelola dan status booking kini Confirmed.',
                'tipe_status' => 'success',
                'is_read' => false,
                'link' => route('pelanggan.riwayat'),
            ]);
        }

        return back()->with('success', 'Pembayaran pesanan ' . ($booking->kode_booking ?? $booking->id) . ' berhasil diverifikasi.');
    }

    public function reject(Request $request, $id)
    {
        $user = Auth::user();
        $lapanganIds = Lapangan::where('id_pengelola', $user->id)->pluck('id');

        $booking = Booking::with(['lapangan', 'pembayaran'])
            ->whereIn('id_lapangan', $lapanganIds)
            ->findOrFail($id);

        $alasan = $request->input('alasan', 'Bukti pembayaran tidak valid atau tidak sesuai.');

        $booking->update(['status' => 'Ditolak']);

        if ($booking->pembayaran) {
            $booking->pembayaran->update([
                'status' => 'Ditolak',
                'catatan_admin' => $alasan,
                'verified_by' => $user->id,
                'verified_at' => now(),
            ]);
        }

        $idPelanggan = $booking->id_pelanggan ?? $booking->id_user ?? null;
        if ($idPelanggan) {
            Notifikasi::create([
                'id_user' => $idPelanggan,
                'judul' => 'Pembayaran Ditolak',
                'pesan' => 'Pembayaran untuk pesanan ' . ($booking->kode_booking ?? '-') . ' ditolak. Alasan: ' . $alasan,
                'tipe_status' => 'danger',
                'is_read' => false,
                'link' => route('pelanggan.riwayat'),
            ]);
        }

        return back()->with('success', 'Pembayaran pesanan ' . ($booking->kode_booking ?? $booking->id) . ' telah ditolak.');
    }
}