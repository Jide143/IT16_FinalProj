<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArchivedDiningOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'dining_order_id',
        'order_code',
        'guest_first_name',
        'guest_last_name',
        'items_json',
        'total_amount',
        'archived_at',
        'notes',
    ];

    protected $casts = [
        'items_json' => 'array',
        'archived_at' => 'datetime',
    ];

    public function diningOrder()
    {
        return $this->belongsTo(DiningOrder::class);
    }
}
