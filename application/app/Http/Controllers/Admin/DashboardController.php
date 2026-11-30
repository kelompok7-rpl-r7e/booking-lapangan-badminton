<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Lapangan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Seluruh pengguna (Figma Hal 10)
        $users = User::orderBy('created_at', 'desc')->get();

        // Seluruh lapangan dari semua pengelola (Figma Hal 11)
        $allLapangans = Lapangan::with('pengelola')->orderBy('created_at', 'desc')->get();

        // Seluruh transaksi sistem global (Figma Hal 12)
        $allBookings = Booking::with('user', 'lapangan')->orderBy('created_at', 'desc')->get();

        return view('admin.dashboard', compact('user', 'users', 'allLapangans', 'allBookings'));
    }
}
