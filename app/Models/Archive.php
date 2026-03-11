<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Archive extends Model
{
    use HasFactory;

    protected $fillable = [
        'reservation_id',
        'guest_first_name',
        'guest_last_name',
        'guest_phone',
        'room_number',
        'check_in_date',
        'check_out_date',
        'total_room_charge',
        'dining_orders_count',
        'dining_orders_total',
        'transactions_count',
        'transactions_total',
        'total_amount',
        'archived_at',
        'notes',
    ];

    protected $casts = [
        'check_in_date' => 'datetime',
        'check_out_date' => 'datetime',
        'archived_at' => 'datetime',
    ];

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }
}
