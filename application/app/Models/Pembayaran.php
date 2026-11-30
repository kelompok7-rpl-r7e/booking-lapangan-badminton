<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayarans';

    protected $primaryKey = 'id';

    public $timestamps = true;

    protected $fillable = [
        'id_booking',
        'metode',
        'jumlah',
        'status',
        'bukti_bayar',
        'gateway_order_id',
        'snap_token',
        'gateway_response',
        'waktu_bayar',
        'diverifikasi_oleh',
        'catatan_verifikasi',
    ];

    protected $hidden = [
        'gateway_response',
    ];

    protected function casts(): array
    {
        return [
            'jumlah'           => 'decimal:2',
            'gateway_response' => 'array',
            'waktu_bayar'      => 'datetime',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class, 'id_booking', 'id');
    }

    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh', 'id');
    }
}
