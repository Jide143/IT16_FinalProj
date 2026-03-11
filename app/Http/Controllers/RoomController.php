<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomType;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class RoomController extends Controller
{
    public function index(Request $request): View
    {
        // Get all rooms for visual grid (no pagination)
        $allRooms = Room::with('roomType')->get();

        // Get filtered and paginated rooms for table
        $query = Room::with('roomType');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('room_type')) {
            $query->where('room_type_id', $request->room_type);
        }

        $rooms = $query->paginate(10);
        $roomTypes = RoomType::all();
        $statusColors = [
            'available' => 'green',
            'reserved' => 'blue',
            'occupied' => 'red',
            'cleaning' => 'yellow',
            'maintenance' => 'orange',
        ];

        return view('rooms.index', compact('allRooms', 'rooms', 'roomTypes', 'statusColors'));
    }

    public function create(): View
    {
        // Only admins can create rooms
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized. Only administrators can create rooms.');
        }

        $roomTypes = RoomType::where('status', 'active')->get();
        return view('rooms.create', compact('roomTypes'));
    }

    public function store(Request $request): RedirectResponse
    {
        // Only admins can create rooms
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized. Only administrators can create rooms.');
        }

        $validated = $request->validate([
            'room_number' => 'required|string|unique:rooms',
            'room_type_id' => 'required|exists:room_types,id',
            'status' => 'required|in:available,reserved,occupied,cleaning,maintenance',
            'floor' => 'nullable|integer',
            'notes' => 'nullable|string',
        ]);

        Room::create($validated);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'create',
            'module' => 'rooms',
            'description' => 'Created room ' . $validated['room_number'],
            'ip_address' => request()->ip(),
        ]);

        return redirect()->route('rooms.index')->with('success', 'Room created successfully!');
    }

    public function show(Room $room): View
    {
        return view('rooms.show', compact('room'));
    }

    public function edit(Room $room): View
    {
        $roomTypes = RoomType::where('status', 'active')->get();
        return view('rooms.edit', compact('room', 'roomTypes'));
    }

    public function update(Request $request, Room $room): RedirectResponse
    {
        $isAdmin = auth()->user()->isAdmin();

        if ($isAdmin) {
            // Admin can update all fields
            $validated = $request->validate([
                'room_number' => 'required|string|unique:rooms,room_number,' . $room->id,
                'room_type_id' => 'required|exists:room_types,id',
                'status' => 'required|in:available,reserved,occupied,cleaning,maintenance',
                'floor' => 'nullable|integer',
                'notes' => 'nullable|string',
            ]);
            $action = 'Updated room';
        } else {
            // Staff can only update status with validation
            $validated = $request->validate([
                'status' => 'required|in:available,reserved,occupied,cleaning,maintenance',
            ]);
            
            // Prevent staff from manually changing status if room has active reservation
            $activeReservation = $room->reservations()
                ->whereIn('status', ['pending', 'confirmed', 'checked_in'])
                ->first();
            
            if ($activeReservation) {
                return redirect()->route('rooms.index')->with('error', 
                    'Cannot change room status. This room has an active reservation. Please handle the reservation first.');
            }

            // Prevent changing from reserved/occupied status unless it's to available (checkout scenario)
            if (in_array($room->status, ['reserved', 'occupied']) && $validated['status'] !== 'available') {
                return redirect()->route('rooms.index')->with('error', 
                    'This room is currently in use. You can only set it to Available when the guest checks out.');
            }

            $action = 'Changed status of room';
        }

        $room->update($validated);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'update',
            'module' => 'rooms',
            'description' => $action . ' ' . $room->room_number,
            'ip_address' => request()->ip(),
        ]);

        return redirect()->route('rooms.index')->with('success', 'Room updated successfully!');
    }

    public function destroy(Room $room): RedirectResponse
    {
        $room->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete',
            'module' => 'rooms',
            'description' => 'Deleted room ' . $room->room_number,
            'ip_address' => request()->ip(),
        ]);

        return redirect()->route('rooms.index')->with('success', 'Room deleted successfully!');
    }
}
