<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArchivedHousekeeping extends Model
{
    use HasFactory;

    protected $fillable = [
        'maintenance_request_id',
        'request_code',
        'room_number',
        'type',
        'description',
        'priority',
        'assigned_to_name',
        'completion_notes',
        'archived_at',
    ];

    protected $casts = [
        'archived_at' => 'datetime',
    ];

    public function maintenanceRequest()
    {
        return $this->belongsTo(MaintenanceRequest::class);
    }
}
