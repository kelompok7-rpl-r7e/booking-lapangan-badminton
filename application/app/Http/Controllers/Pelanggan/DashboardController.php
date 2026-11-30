<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Lapangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Ambil data lapangan badminton yang tersedia (Figma Hal 3)
        $lapangans = Lapangan::with('schedules')->where('status', 'Tersedia')->get();

        // Ambil riwayat pemesanan pelanggan (Figma Hal 5)
        $bookings = Booking::with('lapangan')
            ->where('id_pelanggan', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pelanggan.dashboard', compact('user', 'lapangans', 'bookings'));
    }
}