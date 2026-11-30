<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LapanganSchedule extends Model
{
    use HasFactory;

    protected $table = 'lapangan_schedules';

    protected $fillable = [
        'lapangan_id',
        'day_of_week',
        'start_time',
        'end_time',
        'price',
        'is_available',
        'notes',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_available' => 'boolean',
    ];

    public function lapangan()
    {
        return $this->belongsTo(Lapangan::class, 'lapangan_id');
    }
}
