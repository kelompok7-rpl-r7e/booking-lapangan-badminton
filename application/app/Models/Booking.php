<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    use HasFactory;

    protected $table = 'bookings';

    protected $primaryKey = 'id';

    public $timestamps = true;

    protected $fillable = [
        'kode_booking',
        'id_pelanggan',
        'id_lapangan',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'total_durasi',
        'total_harga',
        'status',
        'batas_bayar',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal'      => 'date',
            'total_durasi' => 'integer',
            'total_harga'  => 'decimal:2',
            'batas_bayar'  => 'datetime',
        ];
    }

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_pelanggan', 'id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_pelanggan', 'id');
    }

    public function lapangan(): BelongsTo
    {
        return $this->belongsTo(Lapangan::class, 'id_lapangan', 'id');
    }

    public function pembayaran(): HasOne
    {
        return $this->hasOne(Pembayaran::class, 'id_booking', 'id');
    }

    public function notifikasis(): HasMany
    {
        return $this->hasMany(Notifikasi::class, 'id_booking', 'id');
    }
}
