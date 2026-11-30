<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Lapangan;
use App\Models\Notifikasi;
use App\Models\Pembayaran;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function getSlots(Request $request)
    {
        $request->validate([
            'lapangan_id' => 'required|exists:lapangans,id',
            'date' => 'required|date',
        ]);

        $lapanganId = (int) $request->lapangan_id;
        $date = Carbon::parse($request->date)->format('Y-m-d');
        $carbonDate = Carbon::parse($date);

        // Otomatis kedaluwarsakan booking Pending yang melewati batas_bayar 15 menit
        $expiredIds = Booking::where('status', 'Pending')
            ->where('batas_bayar', '<=', now())
            ->pluck('id');

        if ($expiredIds->isNotEmpty()) {
            Booking::whereIn('id', $expiredIds)->update(['status' => 'Expired']);
            Pembayaran::whereIn('id_booking', $expiredIds)
                ->where('status', 'Pending')
                ->update(['status' => 'Expired']);
        }

        $lapangan = Lapangan::findOrFail($lapanganId);

        $openHour = (int) substr($lapangan->jam_buka ?? '08:00:00', 0, 2);
        $closeHour = (int) substr($lapangan->jam_tutup ?? '23:00:00', 0, 2);
        if ($closeHour <= $openHour) {
            $openHour = 8;
            $closeHour = 23;
        }

        $bookedSlots = Booking::where('id_lapangan', $lapanganId)
            ->whereDate('tanggal', $date)
            ->whereIn('status', ['Pending', 'Confirmed', 'Completed'])
            ->get();

        $isToday = $carbonDate->isToday();
        $currentTime = now()->format('H:i');
        $resultSlots = [];

        for ($hour = $openHour; $hour < $closeHour; $hour++) {
            $slotStart = sprintf('%02d:00', $hour);
            $slotEnd = sprintf('%02d:00', $hour + 1);
            $isPast = $isToday && ($slotStart <= $currentTime);
            $isBooked = false;
            $bookingStatus = null;

            foreach ($bookedSlots as $b) {
                $bStart = substr($b->jam_mulai, 0, 5);
                $bEnd = substr($b->jam_selesai, 0, 5);

                if ($slotStart < $bEnd && $slotEnd > $bStart) {
                    $isBooked = true;
                    $bookingStatus = $b->status;
                    break;
                }
            }

            $resultSlots[] = [
                'start_time' => $slotStart,
                'end_time' => $slotEnd,
                'display' => str_replace(':', '.', $slotStart) . ' - ' . str_replace(':', '.', $slotEnd),
                'price' => (float) $lapangan->harga_sewa,
                'is_available' => (!$isBooked && !$isPast),
                'status' => $isBooked
                    ? ($bookingStatus === 'Pending' ? 'Menunggu Bayar' : 'Terisi')
                    : ($isPast ? 'Lewat' : 'Tersedia'),
            ];
        }

        return response()->json([
            'success' => true,
            'lapangan' => [
                'id' => $lapangan->id,
                'nama_lapangan' => $lapangan->nama_lapangan,
                'harga_sewa' => (float) $lapangan->harga_sewa,
                'location' => $lapangan->location,
            ],
            'date' => $date,
            'slots' => $resultSlots,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'lapangan_id' => 'required|exists:lapangans,id',
            'booking_date' => 'required|date|after_or_equal:today',
            'slots' => 'required|array|min:1',
            'slots.*' => 'required|string',
            'notes' => 'nullable|string|max:500',
        ]);

        $user = Auth::user();
        $lapanganId = (int) $request->lapangan_id;
        $bookingDate = Carbon::parse($request->booking_date)->format('Y-m-d');
        $selectedSlots = $request->slots;
        sort($selectedSlots);

        $firstSlot = $selectedSlots[0];
        $lastSlot = end($selectedSlots);
        $startTime = Carbon::createFromFormat('H:i', $firstSlot)->format('H:i:s');
        $endTime = Carbon::createFromFormat('H:i', $lastSlot)->addHour()->format('H:i:s');
        $durationHours = count($selectedSlots);

        if (Carbon::parse($bookingDate)->isToday() && $firstSlot <= now()->format('H:i')) {
            return back()->with('error', 'Slot jam yang dipilih sudah lewat waktu saat ini.');
        }

        try {
            $booking = DB::transaction(function () use ($user, $lapanganId, $bookingDate, $startTime, $endTime, $durationHours, $firstSlot, $request) {
                $expiredIds = Booking::where('status', 'Pending')
                    ->where('batas_bayar', '<=', now())
                    ->pluck('id');

                if ($expiredIds->isNotEmpty()) {
                    Booking::whereIn('id', $expiredIds)->update(['status' => 'Expired']);
                    Pembayaran::whereIn('id_booking', $expiredIds)
                        ->where('status', 'Pending')
                        ->update(['status' => 'Expired']);
                }

                $conflict = Booking::where('id_lapangan', $lapanganId)
                    ->whereDate('tanggal', $bookingDate)
                    ->whereIn('status', ['Pending', 'Confirmed', 'Completed'])
                    ->where(function ($q) use ($startTime, $endTime) {
                        $q->where('jam_mulai', '<', $endTime)
                          ->where('jam_selesai', '>', $startTime);
                    })
                    ->lockForUpdate()
                    ->first();

                if ($conflict) {
                    throw new \Exception('Slot jam tersebut baru saja dipesan pengguna lain. Silakan pilih jam lain.');
                }

                $lapangan = Lapangan::lockForUpdate()->findOrFail($lapanganId);
                $totalHarga = (float) $lapangan->harga_sewa * $durationHours;
                $kodeBooking = 'BKG-' . Carbon::parse($bookingDate)->format('Ymd') . '-' . strtoupper(Str::random(5));

                $newBooking = Booking::create([
                    'kode_booking' => $kodeBooking,
                    'id_pelanggan' => $user->id,
                    'id_lapangan' => $lapanganId,
                    'tanggal' => $bookingDate,
                    'jam_mulai' => $startTime,
                    'jam_selesai' => $endTime,
                    'total_durasi' => $durationHours,
                    'total_harga' => $totalHarga,
                    'status' => 'Pending',
                    'batas_bayar' => now()->addMinutes(15),
                    'catatan' => $request->notes,
                ]);

                Pembayaran::create([
                    'id_booking' => $newBooking->id,
                    'metode' => 'Transfer Manual',
                    'jumlah' => $totalHarga,
                    'status' => 'Pending',
                ]);

                Notifikasi::kirim(
                    $user->id,
                    'Pemesanan Berhasil Dibuat',
                    "Pesanan {$kodeBooking} untuk {$lapangan->nama_lapangan} tanggal {$bookingDate} ({$firstSlot}-" . substr($endTime, 0, 5) . ") menunggu pembayaran dalam 15 menit.",
                    'info',
                    route('pelanggan.checkout', $newBooking->id),
                    $newBooking->id
                );

                return $newBooking;
            });

            return redirect()->route('pelanggan.checkout', $booking->id)
                ->with('success', 'Pesanan berhasil dibuat! Silakan selesaikan pembayaran dalam 15 menit.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}