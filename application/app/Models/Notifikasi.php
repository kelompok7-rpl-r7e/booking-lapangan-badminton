<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notifikasi extends Model
{
    use HasFactory;

    protected $table = 'notifikasis';

    protected $primaryKey = 'id';

    public $timestamps = true;

    protected $fillable = [
        'id_user',
        'id_booking',
        'judul',
        'pesan',
        'tipe_status',
        'is_read',
        'link',
    ];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class, 'id_booking', 'id');
    }

    /**
     * Helper cepat untuk mengirim notifikasi ke user
     */
    public static function kirim(
        int $userId,
        string $judul,
        string $pesan,
        string $tipeStatus = 'info',
        ?string $link = null,
        ?int $bookingId = null
    ): self {
        return self::create([
            'id_user'     => $userId,
            'id_booking'  => $bookingId,
            'judul'       => $judul,
            'pesan'       => $pesan,
            'tipe_status' => $tipeStatus,
            'is_read'     => false,
            'link'        => $link,
        ]);
    }
}
