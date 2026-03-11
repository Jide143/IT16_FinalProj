<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class FinancialRecord extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'type',
        'category',
        'amount',
        'description',
        'reservation_id',
        'dining_order_id',
        'receipt_path',
        'record_date',
    ];

    protected $casts = [
        'record_date' => 'date',
    ];

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function diningOrder(): BelongsTo
    {
        return $this->belongsTo(DiningOrder::class);
    }
}
