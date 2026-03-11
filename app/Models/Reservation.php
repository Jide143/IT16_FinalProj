<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'reservation_code',
        'guest_first_name',
        'guest_last_name',
        'guest_phone',
        'room_id',
        'check_in',
        'check_out',
        'number_of_guests',
        'extra_persons',
        'room_rate',
        'extra_person_charge',
        'total_amount',
        'downpayment',
        'remaining_balance',
        'payment_method',
        'gcash_reference',
        'status',
        'notes',
    ];

    protected $casts = [
        'check_in' => 'datetime',
        'check_out' => 'datetime',
    ];

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function diningOrders(): HasMany
    {
        return $this->hasMany(DiningOrder::class);
    }

    public function financialRecords(): HasMany
    {
        return $this->hasMany(FinancialRecord::class);
    }

    public function addOns(): BelongsToMany
    {
        return $this->belongsToMany(AddOn::class, 'reservation_add_ons')
            ->withPivot('quantity', 'price')
            ->withTimestamps();
    }

    public function getAddOnsTotal(): float
    {
        return $this->addOns()
            ->get()
            ->sum(function ($addon) {
                return $addon->pivot->price * $addon->pivot->quantity;
            });
    }
}
