@extends('layout')

@section('title', 'Edit Menu Item')
@section('page-title', 'Edit Menu Item')

@section('content')
    <div class="card">
        <div class="card-header">Edit Menu Item</div>
        <div class="card-body">
            <form action="{{ route('menu.update', $menuItem) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Item Name</label>
                        <input type="text" id="name" name="name" value="{{ $menuItem->name }}" required>
                    </div>

                    <div class="form-group">
                        <label for="category">Category</label>
                        <select id="category" name="category" required>
                            <option value="Filipino meals" {{ $menuItem->category === 'Filipino meals' ? 'selected' : '' }}>Filipino Meals</option>
                            <option value="Seafood" {{ $menuItem->category === 'Seafood' ? 'selected' : '' }}>Seafood</option>
                            <option value="Grilled meals" {{ $menuItem->category === 'Grilled meals' ? 'selected' : '' }}>Grilled Meals</option>
                            <option value="Snacks" {{ $menuItem->category === 'Snacks' ? 'selected' : '' }}>Snacks</option>
                            <option value="Drinks" {{ $menuItem->category === 'Drinks' ? 'selected' : '' }}>Drinks</option>
                            <option value="Group meals" {{ $menuItem->category === 'Group meals' ? 'selected' : '' }}>Group Meals</option>
                            <option value="Buffet" {{ $menuItem->category === 'Buffet' ? 'selected' : '' }}>Buffet</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="price">Price</label>
                        <input type="number" id="price" name="price" step="0.01" value="{{ $menuItem->price }}" required>
                    </div>

                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status" required>
                            <option value="available" {{ $menuItem->status === 'available' ? 'selected' : '' }}>Available</option>
                            <option value="unavailable" {{ $menuItem->status === 'unavailable' ? 'selected' : '' }}>Unavailable</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description">{{ $menuItem->description }}</textarea>
                </div>

                <div style="display: flex; gap: 10px; margin-top: 30px;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Item
                    </button>
                    <a href="{{ route('menu.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
