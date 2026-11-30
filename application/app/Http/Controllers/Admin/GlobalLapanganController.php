<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lapangan;
use Illuminate\Http\Request;

class GlobalLapanganController extends Controller
{
    /**
     * Menampilkan Seluruh Lapangan Sistem dari Semua Pengelola (Figma Halaman 11, SRS FR-13)
     */
    public function index(Request $request)
    {
        $category = $request->query('category');
        $status = $request->query('status');

        $query = Lapangan::with(['pengelola'])->withCount('bookings');

        if ($category) {
            $query->where('category', $category);
        }

        if ($status) {
            $query->where('status', $status);
        }

        $lapangans = $query->orderBy('id', 'desc')->paginate(12);

        return view('admin.lapangan', compact('lapangans', 'category', 'status'));
    }
}
