<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\JsonResponse;

class ApiController extends Controller
{
    public function getAvailableRooms($roomTypeId): JsonResponse
    {
        $rooms = Room::where('room_type_id', $roomTypeId)
            ->where('status', 'available')
            ->get(['id', 'room_number', 'floor']);

        return response()->json($rooms);
    }
}
