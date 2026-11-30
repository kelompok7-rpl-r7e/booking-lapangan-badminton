<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Lapangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $month = (int) $request->query('month', now()->month);
        $year = (int) $request->query('year', now()->year);

        $lapangans = Lapangan::where('id_pengelola', $user->id)
            ->orderBy('nama_lapangan')
            ->get();

        $lapanganIds = $lapangans->pluck('id');

        $bookings = Booking::with(['lapangan', 'pelanggan', 'pembayaran'])
            ->whereIn('id_lapangan', $lapanganIds)
            ->whereYear('tanggal', $year)
            ->whereMonth('tanggal', $month)
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam_mulai', 'desc')
            ->get();

        $totalTransaksi = $bookings->count();
        $totalLunas = $bookings->whereIn('status', ['Confirmed', 'Completed'])->count();
        $totalPending = $bookings->where('status', 'Pending')->count();
        $totalBatal = $bookings->whereNotIn('status', ['Confirmed', 'Completed', 'Pending'])->count();

        $totalPendapatan = $bookings
            ->whereIn('status', ['Confirmed', 'Completed'])
            ->sum('total_harga');

        $pendapatanPerLapangan = $lapangans->map(function ($lap) use ($bookings) {
            $lapBookings = $bookings->where('id_lapangan', $lap->id);
            return [
                'lapangan' => $lap,
                'jumlah_booking' => $lapBookings->count(),
                'pendapatan' => $lapBookings
                    ->whereIn('status', ['Confirmed', 'Completed'])
                    ->sum('total_harga'),
            ];
        });

        return view('pengelola.laporan', compact(
            'user',
            'month',
            'year',
            'lapangans',
            'bookings',
            'totalTransaksi',
            'totalLunas',
            'totalPending',
            'totalBatal',
            'totalPendapatan',
            'pendapatanPerLapangan'
        ));
    }
}