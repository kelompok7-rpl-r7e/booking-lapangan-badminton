<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lapangan extends Model
{
    use HasFactory;

    protected $table = 'lapangans';

    protected $primaryKey = 'id';

    public $timestamps = true;

    protected $fillable = [
        'id_pengelola',
        'nama_lapangan',
        'harga_sewa',
        'deskripsi',
        'tipe_lantai',
        'is_indoor',
        'jam_buka',
        'jam_tutup',
        'hari_operasional',
        'location',
        'foto_lapangan',
        'status',
        'is_aktif',
    ];

    protected function casts(): array
    {
        return [
            'harga_sewa'       => 'decimal:2',
            'is_indoor'        => 'boolean',
            'is_aktif'         => 'boolean',
            'hari_operasional' => 'array',
        ];
    }

    public function pengelola(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_pengelola', 'id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'id_lapangan', 'id');
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(LapanganSchedule::class, 'lapangan_id', 'id');
    }
}
