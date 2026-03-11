@extends('layout')

@section('title', 'Room Details')
@section('page-title', 'Room ' . $room->room_number)

@section('content')
    <div style="display: flex; gap: 20px; margin-bottom: 20px;">
        <h1 class="page-title">Room {{ $room->room_number }}</h1>
        <a href="{{ route('rooms.index') }}" class="btn btn-secondary">Back</a>
        <a href="{{ route('rooms.edit', $room) }}" class="btn btn-primary">Edit</a>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
        <div class="card">
            <div class="card-header">Room Information</div>
            <div class="card-body">
                <p><strong>Room Number:</strong> {{ $room->room_number }}</p>
                <p><strong>Type:</strong> {{ $room->roomType->name }}</p>
                <p><strong>Floor:</strong> {{ $room->floor ?? 'N/A' }}</p>
                <p><strong>Capacity:</strong> {{ $room->roomType->capacity }} guests</p>
                <p><strong>Rate/Night:</strong> ₱{{ number_format($room->roomType->price_per_night, 2) }}</p>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Status</div>
            <div class="card-body">
                <span class="badge badge-{{ $room->status === 'available' ? 'success' : ($room->status === 'occupied' ? 'danger' : 'primary') }}" style="font-size: 16px; padding: 10px 15px;">
                    {{ ucfirst($room->status) }}
                </span>
            </div>
        </div>
    </div>

    @if($room->notes)
        <div class="card" style="margin-top: 20px;">
            <div class="card-header">Notes</div>
            <div class="card-body">
                {{ $room->notes }}
            </div>
        </div>
    @endif

    <div style="margin-top: 30px;">
        <form action="{{ route('rooms.destroy', $room) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                <i class="fas fa-trash"></i> Delete Room
            </button>
        </form>
    </div>
@endsection
