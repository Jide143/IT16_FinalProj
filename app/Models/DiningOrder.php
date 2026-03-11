<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class DiningOrder extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'order_code',
        'reservation_id',
        'items_json',
        'total_amount',
        'status',
        'notes',
        'delivered_at',
        'is_paid',
    ];

    protected $casts = [
        'items_json' => 'array',
        'delivered_at' => 'datetime',
        'is_paid' => 'boolean',
    ];

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function financialRecords()
    {
        return $this->hasMany(FinancialRecord::class);
    }
}
