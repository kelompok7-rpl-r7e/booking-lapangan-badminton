<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotifikasiController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $notifikasis = Notifikasi::where('id_user', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('pelanggan.notifikasi', compact('notifikasis', 'user'));
    }

    public function markAsRead($id)
    {
        $notifikasi = Notifikasi::where('id_user', Auth::id())->findOrFail($id);
        $notifikasi->update(['is_read' => true]);

        if (!empty($notifikasi->link)) {
            return redirect($notifikasi->link);
        }

        return back()->with('success', 'Notifikasi telah ditandai sebagai dibaca.');
    }

    public function markAllAsRead()
    {
        Notifikasi::where('id_user', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return back()->with('success', 'Semua notifikasi telah ditandai sebagai dibaca.');
    }
}