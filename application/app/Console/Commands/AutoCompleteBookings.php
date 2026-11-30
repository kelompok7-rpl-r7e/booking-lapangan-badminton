<?php

namespace App\Console\Commands;

use App\Models\Booking;
use App\Models\Notifikasi;
use Carbon\Carbon;
use Illuminate\Console\Command;

/**
 * AutoCompleteBookings
 *
 * Artisan Command untuk auto-complete booking yang sudah melewati waktu bermain.
 * Sesuai SRS FR-17 & State Machine Diagram: Status 'Confirmed' → 'Selesai'
 * setelah end_time booking terlewati.
 */
class AutoCompleteBookings extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'booking:auto-complete';

    /**
     * The console command description.
     */
    protected $description = 'Otomatis mengubah status booking Confirmed menjadi Selesai jika waktu bermain telah berakhir (SRS FR-17, State Machine)';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $now = Carbon::now();

        // Ambil booking yang Confirmed & waktu bermain sudah selesai
        $bookings = Booking::with(['user', 'lapangan'])
            ->where('status', 'Confirmed')
            ->whereDate('booking_date', '<=', $now->toDateString())
            ->get()
            ->filter(function ($booking) use ($now) {
                // Gabungkan tanggal booking + end_time untuk perbandingan tepat
                $endDateTime = Carbon::parse($booking->booking_date->format('Y-m-d') . ' ' . $booking->end_time);
                return $now->greaterThan($endDateTime);
            });

        $count = 0;

        foreach ($bookings as $booking) {
            $booking->update(['status' => 'Selesai']);

            // Kirim notifikasi kepada pelanggan
            Notifikasi::create([
                'user_id'  => $booking->user_id,
                'title'    => 'Sesi Bermain Selesai',
                'message'  => "Booking #{$booking->booking_code} di {$booking->lapangan->name} telah selesai. Terima kasih telah menggunakan layanan kami!",
                'type'     => 'success',
                'is_read'  => false,
                'link'     => route('pelanggan.riwayat'),
            ]);

            $count++;
            $this->line("  ✓ Booking #{$booking->booking_code} → Selesai");
        }

        $this->info("Auto-complete selesai: {$count} booking diperbarui ke status 'Selesai'.");

        return Command::SUCCESS;
    }
}
