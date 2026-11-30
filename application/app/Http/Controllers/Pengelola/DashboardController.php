<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Lapangan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Lapangan milik pengelola (NFR-17)
        $lapangans = Lapangan::where('id_pengelola', $user->id)
            ->orderBy('id', 'desc')
            ->get();

        $lapanganIds = $lapangans->pluck('id');

        $bookings = Booking::with(['lapangan', 'pelanggan', 'pembayaran'])
            ->whereIn('id_lapangan', $lapanganIds)
            ->orderBy('created_at', 'desc')
            ->get();

        $totalBookings = $bookings->count();
        $totalLapangan = $lapangans->count();

        $pendingVerifikasi = Pembayaran::whereHas('booking', function ($q) use ($lapanganIds) {
                $q->whereIn('id_lapangan', $lapanganIds);
            })
            ->where('status', 'Menunggu Verifikasi')
            ->count();

        $totalPendapatan = $bookings
            ->whereIn('status', ['Confirmed', 'Completed'])
            ->sum('total_harga');

        $recentBookings = $bookings->take(10);

        return view('pengelola.dashboard', compact(
            'user',
            'lapangans',
            'bookings',
            'recentBookings',
            'totalBookings',
            'totalLapangan',
            'pendingVerifikasi',
            'totalPendapatan'
        ));
    }
}