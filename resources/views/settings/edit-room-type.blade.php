@extends('layout')

@section('title', 'Edit Room Type')
@section('page-title', 'Edit Room Type')

@section('content')
    <div class="card">
        <div class="card-header">Edit Room Type: {{ $roomType->name }}</div>
        <div class="card-body">
            <form action="{{ route('settings.update-room-type', $roomType) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Room Type Name</label>
                        <input type="text" id="name" name="name" value="{{ $roomType->name }}" required>
                    </div>

                    <div class="form-group">
                        <label for="capacity">Capacity (Guests)</label>
                        <input type="number" id="capacity" name="capacity" min="1" value="{{ $roomType->capacity }}" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="price_per_night">Price Per Night</label>
                        <input type="number" id="price_per_night" name="price_per_night" step="0.01" value="{{ $roomType->price_per_night }}" required>
                    </div>

                    <div class="form-group">
                        <label for="extra_person_rate">Extra Person Rate</label>
                        <input type="number" id="extra_person_rate" name="extra_person_rate" step="0.01" value="{{ $roomType->extra_person_rate }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description">{{ $roomType->description }}</textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status" required>
                            <option value="active" {{ $roomType->status === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ $roomType->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>

                <div style="display: flex; gap: 10px; margin-top: 30px;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Room Type
                    </button>
                    <a href="{{ route('settings.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
