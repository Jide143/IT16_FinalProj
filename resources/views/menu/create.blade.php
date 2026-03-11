@extends('layout')

@section('title', 'Create Menu Item')
@section('page-title', 'Add Menu Item')

@section('content')
    <div class="card">
        <div class="card-header">Create New Menu Item</div>
        <div class="card-body">
            <form action="{{ route('menu.store') }}" method="POST">
                @csrf

                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Item Name <span style="color: red;">*</span></label>
                        <input type="text" id="name" name="name" required value="{{ old('name') }}">
                    </div>

                    <div class="form-group">
                        <label for="category">Category <span style="color: red;">*</span></label>
                        <select id="category" name="category" required>
                            <option value="">Select Category</option>
                            <option value="Filipino meals" {{ old('category') === 'Filipino meals' ? 'selected' : '' }}>Filipino Meals</option>
                            <option value="Seafood" {{ old('category') === 'Seafood' ? 'selected' : '' }}>Seafood</option>
                            <option value="Grilled meals" {{ old('category') === 'Grilled meals' ? 'selected' : '' }}>Grilled Meals</option>
                            <option value="Snacks" {{ old('category') === 'Snacks' ? 'selected' : '' }}>Snacks</option>
                            <option value="Drinks" {{ old('category') === 'Drinks' ? 'selected' : '' }}>Drinks</option>
                            <option value="Group meals" {{ old('category') === 'Group meals' ? 'selected' : '' }}>Group Meals</option>
                            <option value="Buffet" {{ old('category') === 'Buffet' ? 'selected' : '' }}>Buffet</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="price">Price <span style="color: red;">*</span></label>
                        <input type="number" id="price" name="price" step="0.01" required value="{{ old('price') }}">
                    </div>

                    <div class="form-group">
                        <label for="status">Status <span style="color: red;">*</span></label>
                        <select id="status" name="status" required>
                            <option value="available" {{ old('status') === 'available' ? 'selected' : '' }}>Available</option>
                            <option value="unavailable" {{ old('status') === 'unavailable' ? 'selected' : '' }}>Unavailable</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description">{{ old('description') }}</textarea>
                </div>

                <div style="display: flex; gap: 10px; margin-top: 30px;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Create Item
                    </button>
                    <a href="{{ route('menu.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
