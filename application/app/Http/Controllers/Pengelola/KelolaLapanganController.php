<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\Lapangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class KelolaLapanganController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $lapangans = Lapangan::withCount(['bookings', 'schedules'])
            ->where('id_pengelola', $user->id)
            ->orderBy('id', 'desc')
            ->get();

        return view('pengelola.lapangan.index', compact('user', 'lapangans'));
    }

    public function create()
    {
        return view('pengelola.lapangan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lapangan' => 'required|string|max:150',
            'jenis_lantai' => 'nullable|string|max:100',
            'harga_per_jam' => 'required|numeric|min:0',
            'lokasi' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
            'status' => 'nullable|string|max:50',
            'foto' => 'nullable|image|max:2048',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('lapangan', 'public');
        }

        Lapangan::create([
            'id_pengelola' => Auth::id(),
            'nama_lapangan' => $validated['nama_lapangan'],
            'jenis_lantai' => $validated['jenis_lantai'] ?? 'Karpet Vinyl',
            'harga_per_jam' => $validated['harga_per_jam'],
            'lokasi' => $validated['lokasi'] ?? null,
            'deskripsi' => $validated['deskripsi'] ?? null,
            'status' => $validated['status'] ?? 'Tersedia',
            'foto' => $fotoPath,
        ]);

        return redirect()->route('pengelola.lapangan.index')
            ->with('success', 'Data lapangan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $lapangan = Lapangan::where('id_pengelola', Auth::id())->findOrFail($id);

        return view('pengelola.lapangan.edit', compact('lapangan'));
    }

    public function update(Request $request, $id)
    {
        $lapangan = Lapangan::where('id_pengelola', Auth::id())->findOrFail($id);

        $validated = $request->validate([
            'nama_lapangan' => 'required|string|max:150',
            'jenis_lantai' => 'nullable|string|max:100',
            'harga_per_jam' => 'required|numeric|min:0',
            'lokasi' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
            'status' => 'nullable|string|max:50',
            'foto' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if (!empty($lapangan->foto) && Storage::disk('public')->exists($lapangan->foto)) {
                Storage::disk('public')->delete($lapangan->foto);
            }
            $lapangan->foto = $request->file('foto')->store('lapangan', 'public');
        }

        $lapangan->update([
            'nama_lapangan' => $validated['nama_lapangan'],
            'jenis_lantai' => $validated['jenis_lantai'] ?? $lapangan->jenis_lantai,
            'harga_per_jam' => $validated['harga_per_jam'],
            'lokasi' => $validated['lokasi'] ?? $lapangan->lokasi,
            'deskripsi' => $validated['deskripsi'] ?? $lapangan->deskripsi,
            'status' => $validated['status'] ?? $lapangan->status,
            'foto' => $lapangan->foto,
        ]);

        return redirect()->route('pengelola.lapangan.index')
            ->with('success', 'Data lapangan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $lapangan = Lapangan::where('id_pengelola', Auth::id())->findOrFail($id);

        if (!empty($lapangan->foto) && Storage::disk('public')->exists($lapangan->foto)) {
            Storage::disk('public')->delete($lapangan->foto);
        }

        $lapangan->delete();

        return redirect()->route('pengelola.lapangan.index')
            ->with('success', 'Data lapangan berhasil dihapus.');
    }
}