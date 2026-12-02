<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Notifikasi;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function show($id)
    {
        $booking = Booking::with(['lapangan.pengelola', 'pembayaran'])->findOrFail($id);

        if ((int) $booking->id_pelanggan !== (int) Auth::id()) {
            abort(403, 'Akses tidak diizinkan.');
        }

        if ($booking->status === 'Pending' && $booking->batas_bayar && now()->greaterThan($booking->batas_bayar)) {
            $booking->update(['status' => 'Expired']);
            Pembayaran::where('id_booking', $booking->id)
                ->where('status', 'Pending')
                ->update(['status' => 'Expired']);

            Notifikasi::kirim(
                $booking->id_pelanggan,
                'Batas Pembayaran Berakhir',
                "Pesanan {$booking->kode_booking} telah kedaluwarsa karena melebihi batas waktu 15 menit.",
                'warning',
                route('pelanggan.dashboard'),
                $booking->id
            );
        }

        $remainingSeconds = 0;
        if ($booking->status === 'Pending' && $booking->batas_bayar) {
            $remainingSeconds = max(0, (int) now()->diffInSeconds($booking->batas_bayar, false));
        }

        return view('pelanggan.checkout', compact('booking', 'remainingSeconds'));
    }

    public function uploadTransfer(Request $request, $id)
    {
        $booking = Booking::with(['lapangan', 'pembayaran'])->findOrFail($id);

        if ((int) $booking->id_pelanggan !== (int) Auth::id()) {
            abort(403, 'Akses tidak diizinkan.');
        }

        if ($booking->status !== 'Pending') {
            return back()->with('error', 'Pesanan tidak dalam status menunggu pembayaran.');
        }

        if ($booking->batas_bayar && now()->greaterThan($booking->batas_bayar)) {
            $booking->update(['status' => 'Expired']);
            Pembayaran::where('id_booking', $booking->id)
                ->where('status', 'Pending')
                ->update(['status' => 'Expired']);

            return back()->with('error', 'Waktu pembayaran telah habis (Expired). Slot lapangan telah dilepaskan kembali.');
        }

        $paymentMethod = $request->input('payment_method')
            ?? $request->input('metode_pembayaran')
            ?? 'Transfer Manual';
        $request->merge(['payment_method' => $paymentMethod]);

        $fileKey = $request->hasFile('payment_proof') ? 'payment_proof' : 'bukti_bayar';

        $request->validate([
            'payment_method' => 'required|string',
            $fileKey => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ], [
            $fileKey . '.required' => 'Bukti pembayaran wajib diunggah.',
            $fileKey . '.mimes' => 'Format bukti pembayaran harus JPG, JPEG, PNG, atau PDF.',
            $fileKey . '.max' => 'Ukuran file bukti pembayaran maksimal 5 MB.',
        ]);

        $path = $request->file($fileKey)->store('bukti-bayar', 'public');

        $metodeMap = [
            'QRIS' => 'E-Wallet',
            'E-Wallet' => 'E-Wallet',
            'Virtual Account' => 'Virtual Account',
            'Transfer Manual' => 'Transfer Manual',
        ];
        $metode = $metodeMap[$paymentMethod] ?? 'Transfer Manual';

        Pembayaran::updateOrCreate(
            ['id_booking' => $booking->id],
            [
                'metode' => $metode,
                'jumlah' => $booking->total_harga,
                'status' => 'Menunggu Verifikasi',
                'bukti_bayar' => $path,
                'waktu_bayar' => now(),
            ]
        );

        Notifikasi::kirim(
            $booking->id_pelanggan,
            'Bukti Pembayaran Terkirim',
            "Bukti bayar untuk pesanan {$booking->kode_booking} berhasil diunggah dan menunggu verifikasi pengelola.",
            'info',
            route('pelanggan.riwayat'),
            $booking->id
        );

        if ($booking->lapangan && $booking->lapangan->id_pengelola) {
            Notifikasi::kirim(
                $booking->lapangan->id_pengelola,
                'Verifikasi Pembayaran Baru',
                "Ada bukti pembayaran baru untuk pesanan {$booking->kode_booking} yang perlu diverifikasi.",
                'info',
                route('pengelola.verifikasi'),
                $booking->id
            );
        }

        return redirect()->route('pelanggan.riwayat')
            ->with('success', 'Bukti pembayaran berhasil dikirim. Menunggu verifikasi pengelola.');
    }

    public function payOnline(Request $request, $id)
    {
        $booking = Booking::with(['lapangan', 'pembayaran'])->findOrFail($id);

        if ((int) $booking->id_pelanggan !== (int) Auth::id()) {
            abort(403, 'Akses tidak diizinkan.');
        }

        if ($booking->status !== 'Pending') {
            return back()->with('error', 'Pesanan tidak dapat dibayar.');
        }

        if ($booking->batas_bayar && now()->greaterThan($booking->batas_bayar)) {
            $booking->update(['status' => 'Expired']);
            return back()->with('error', 'Waktu pembayaran telah habis.');
        }

        $rawMetode = $request->input('channel') ?? $request->input('metode_pembayaran') ?? 'Virtual Account';
        $metode = (stripos($rawMetode, 'e-wallet') !== false || stripos($rawMetode, 'qris') !== false)
            ? 'E-Wallet'
            : ((stripos($rawMetode, 'manual') !== false) ? 'Transfer Manual' : 'Virtual Account');

        Pembayaran::updateOrCreate(
            ['id_booking' => $booking->id],
            [
                'metode' => $metode,
                'jumlah' => $booking->total_harga,
                'status' => 'Terverifikasi',
                'waktu_bayar' => now(),
            ]
        );

        $booking->update(['status' => 'Confirmed']);

        Notifikasi::kirim(
            $booking->id_pelanggan,
            'Pembayaran Berhasil & Terkonfirmasi',
            "Pembayaran pesanan {$booking->kode_booking} telah berhasil. Jadwal main Anda sudah terkonfirmasi.",
            'success',
            route('pelanggan.riwayat'),
            $booking->id
        );

        return redirect()->route('pelanggan.riwayat')
            ->with('success', 'Pembayaran berhasil! Booking Anda sudah terkonfirmasi.');
    }
}