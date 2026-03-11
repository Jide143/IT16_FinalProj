@extends('layout')

@section('title', 'Edit Reservation')
@section('page-title', 'Edit Reservation')

@section('content')
    <div class="card">
        <div class="card-header">Edit Reservation {{ $reservation->reservation_code }}</div>
        <div class="card-body">
            <form action="{{ route('reservations.update', $reservation) }}" method="POST">
                @csrf
                @method('PUT')

                <h3 style="margin-bottom: 20px; color: var(--ocean-blue);">Guest Information</h3>
                <div class="form-row">
                    <div class="form-group">
                        <label for="guest_first_name">First Name</label>
                        <input type="text" id="guest_first_name" name="guest_first_name" value="{{ $reservation->guest_first_name }}" required>
                    </div>
                    <div class="form-group">
                        <label for="guest_last_name">Last Name</label>
                        <input type="text" id="guest_last_name" name="guest_last_name" value="{{ $reservation->guest_last_name }}" required>
                    </div>
                </div>

                <h3 style="margin-bottom: 20px; margin-top: 30px; color: var(--ocean-blue);">Stay Details</h3>
                <div class="form-row">
                    <div class="form-group">
                        <label for="check_in">Check-in</label>
                        <input type="datetime-local" id="check_in" name="check_in" value="{{ $reservation->check_in->format('Y-m-dTH:i') }}" required>
                    </div>
                    <div class="form-group">
                        <label for="check_out">Check-out</label>
                        <input type="datetime-local" id="check_out" name="check_out" value="{{ $reservation->check_out->format('Y-m-dTH:i') }}" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="number_of_guests">Number of Guests</label>
                        <input type="number" id="number_of_guests" name="number_of_guests" value="{{ $reservation->number_of_guests }}" required>
                    </div>
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status" required>
                            <option value="reserved" {{ $reservation->status === 'reserved' ? 'selected' : '' }}>Reserved</option>
                            <option value="checked_in" {{ $reservation->status === 'checked_in' ? 'selected' : '' }}>Checked In</option>
                            <option value="checked_out" {{ $reservation->status === 'checked_out' ? 'selected' : '' }}>Checked Out</option>
                            <option value="cancelled" {{ $reservation->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                </div>

                <div style="display: flex; gap: 10px; margin-top: 30px;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Reservation
                    </button>
                    <a href="{{ route('reservations.show', $reservation) }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
