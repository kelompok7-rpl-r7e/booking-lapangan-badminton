<?php

namespace App\Console\Commands;

use App\Models\Booking;
use App\Models\Notifikasi;
use Carbon\Carbon;
use Illuminate\Console\Command;

/**
 * AutoExpireBookings
 *
 * Artisan Command untuk auto-expire booking yang melewati batas waktu pembayaran.
 * Sesuai SRS NFR-19 & State Machine Diagram: Status 'Pending' → 'Expired'
 * jika expires_at sudah terlewati dan belum ada konfirmasi pembayaran.
 */
class AutoExpireBookings extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'booking:auto-expire';

    /**
     * The console command description.
     */
    protected $description = 'Otomatis mengubah status booking Pending menjadi Expired jika melewati batas waktu pembayaran (SRS NFR-19, State Machine)';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $now = Carbon::now();

        $bookings = Booking::with(['user', 'lapangan'])
            ->where('status', 'Pending')
            ->where('expires_at', '<', $now)
            ->get();

        $count = 0;

        foreach ($bookings as $booking) {
            $booking->update([
                'status'         => 'Expired',
                'payment_status' => 'Gagal',
            ]);

            // Kirim notifikasi kepada pelanggan
            Notifikasi::create([
                'user_id'  => $booking->user_id,
                'title'    => 'Booking Kadaluarsa',
                'message'  => "Booking #{$booking->booking_code} di {$booking->lapangan->name} telah kadaluarsa karena pembayaran tidak diterima dalam batas waktu. Silakan buat booking baru.",
                'type'     => 'warning',
                'is_read'  => false,
                'link'     => route('pelanggan.dashboard'),
            ]);

            $count++;
            $this->line("  ⚠ Booking #{$booking->booking_code} → Expired");
        }

        $this->info("Auto-expire selesai: {$count} booking diperbarui ke status 'Expired'.");

        return Command::SUCCESS;
    }
}
