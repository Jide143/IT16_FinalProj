@extends('layout')

@section('title', 'Create Room Type')
@section('page-title', 'Add Room Type')

@section('content')
    <div class="card">
        <div class="card-header">Create New Room Type</div>
        <div class="card-body">
            <form action="{{ route('settings.store-room-type') }}" method="POST">
                @csrf

                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Room Type Name <span style="color: red;">*</span></label>
                        <input type="text" id="name" name="name" required value="{{ old('name') }}">
                    </div>

                    <div class="form-group">
                        <label for="capacity">Capacity (Guests) <span style="color: red;">*</span></label>
                        <input type="number" id="capacity" name="capacity" min="1" required value="{{ old('capacity') }}">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="price_per_night">Price Per Night <span style="color: red;">*</span></label>
                        <input type="number" id="price_per_night" name="price_per_night" step="0.01" required value="{{ old('price_per_night') }}">
                    </div>

                    <div class="form-group">
                        <label for="extra_person_rate">Extra Person Rate <span style="color: red;">*</span></label>
                        <input type="number" id="extra_person_rate" name="extra_person_rate" step="0.01" required value="{{ old('extra_person_rate') }}">
                    </div>
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description">{{ old('description') }}</textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="status">Status <span style="color: red;">*</span></label>
                        <select id="status" name="status" required>
                            <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>

                <div style="display: flex; gap: 10px; margin-top: 30px;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Create Room Type
                    </button>
                    <a href="{{ route('settings.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
