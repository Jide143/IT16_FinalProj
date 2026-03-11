@extends('layout')

@section('title', 'Edit Room')
@section('page-title', 'Edit Room')

@section('content')
    @php
        $isAdmin = auth()->user()->isAdmin();
        $activeReservation = $room->reservations()
            ->whereIn('status', ['pending', 'confirmed', 'checked_in'])
            ->first();
        $hasActiveReservation = !is_null($activeReservation);
    @endphp

    <div class="card">
        <div class="card-header">Edit Room {{ $room->room_number }}</div>
        <div class="card-body">
            @if(!$isAdmin)
                <div style="background-color: #fff3cd; border: 1px solid #ffc107; color: #856404; padding: 12px; border-radius: 4px; margin-bottom: 20px;">
                    <strong>Note:</strong> As staff, you can only change the room status. Other room details are read-only.
                </div>
            @endif

            @if($hasActiveReservation && !$isAdmin)
                <div style="background-color: #ffebee; border: 1px solid #ef5350; color: #c62828; padding: 12px; border-radius: 4px; margin-bottom: 20px;">
                    <i class="fas fa-exclamation-triangle"></i>
                    <strong>Room Status Locked:</strong> This room has an active reservation ({{ ucfirst($activeReservation->status) }}). 
                    You cannot change the room status until the guest checks out or the reservation is cancelled.
                </div>
            @endif

            <form action="{{ route('rooms.update', $room) }}" method="POST">
                @csrf
                @method('PUT')

                @if($isAdmin)
                    <div class="form-row">
                        <div class="form-group">
                            <label for="room_number">Room Number</label>
                            <input type="text" id="room_number" name="room_number" value="{{ $room->room_number }}" required>
                        </div>

                        <div class="form-group">
                            <label for="room_type_id">Room Type</label>
                            <select id="room_type_id" name="room_type_id" required>
                                @foreach($roomTypes as $type)
                                    <option value="{{ $type->id }}" {{ $room->room_type_id == $type->id ? 'selected' : '' }}>
                                        {{ $type->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="floor">Floor</label>
                            <input type="number" id="floor" name="floor" value="{{ $room->floor }}">
                        </div>
                    </div>
                @else
                    <!-- Read-only fields for staff -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="room_number">Room Number</label>
                            <input type="text" id="room_number" value="{{ $room->room_number }}" disabled>
                        </div>

                        <div class="form-group">
                            <label for="room_type_id">Room Type</label>
                            <select id="room_type_id" disabled>
                                <option>{{ $room->roomType->name }}</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="floor">Floor</label>
                            <input type="number" id="floor" value="{{ $room->floor }}" disabled>
                        </div>
                    </div>
                @endif

                <div class="form-row">
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status" required {{ ($hasActiveReservation && !$isAdmin) ? 'disabled' : '' }}>
                            <option value="available" {{ $room->status === 'available' ? 'selected' : '' }}>Available</option>
                            <option value="reserved" {{ $room->status === 'reserved' ? 'selected' : '' }}>Reserved</option>
                            <option value="occupied" {{ $room->status === 'occupied' ? 'selected' : '' }}>Occupied</option>
                            <option value="cleaning" {{ $room->status === 'cleaning' ? 'selected' : '' }}>Cleaning</option>
                            <option value="maintenance" {{ $room->status === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                        </select>
                    </div>
                </div>

                @if($isAdmin)
                    <div class="form-group">
                        <label for="notes">Notes</label>
                        <textarea id="notes" name="notes">{{ $room->notes }}</textarea>
                    </div>
                @else
                    <div class="form-group">
                        <label for="notes">Notes</label>
                        <textarea id="notes" disabled>{{ $room->notes }}</textarea>
                    </div>
                @endif

                <div style="display: flex; gap: 10px; margin-top: 30px;">
                    <button type="submit" class="btn btn-primary" {{ ($hasActiveReservation && !$isAdmin) ? 'disabled' : '' }} style="{{ ($hasActiveReservation && !$isAdmin) ? 'opacity: 0.5; cursor: not-allowed;' : '' }}">
                        <i class="fas fa-save"></i> Update {{ $isAdmin ? 'Room' : 'Status' }}
                    </button>
                    <a href="{{ route('rooms.show', $room) }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
