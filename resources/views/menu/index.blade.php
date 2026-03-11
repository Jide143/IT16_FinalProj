@extends('layout')

@section('title', 'Menu Management')
@section('page-title', 'Menu Items')

@section('content')
    <style>
        .settings-nav {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }

        .settings-nav a {
            position: relative;
            transition: all 0.3s ease;
        }

        .settings-nav a.active {
            background: linear-gradient(135deg, #0a4a7d 0%, #0E6BA8 100%) !important;
            box-shadow: 0 4px 12px rgba(14, 107, 168, 0.3);
            transform: translateY(-2px);
        }

        .settings-nav a.active::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 50%;
            transform: translateX(-50%);
            width: 30px;
            height: 3px;
            background: #0E6BA8;
            border-radius: 2px;
        }
    </style>

    <!-- Settings Navigation -->
    <div class="settings-nav">
        <a href="{{ route('settings.index') }}" class="btn btn-primary settings-nav-link" data-section="users">
            <i class="fas fa-users"></i> User Management
        </a>
        <a href="{{ route('settings.index') }}" class="btn btn-primary settings-nav-link" data-section="room-types">
            <i class="fas fa-door-open"></i> Room Types
        </a>
        <a href="{{ route('menu.index') }}" class="btn btn-primary settings-nav-link active" data-section="menu">
            <i class="fas fa-utensils"></i> Menu Items
        </a>
        <a href="{{ route('settings.archives.index') }}" class="btn btn-primary settings-nav-link" data-section="archives">
            <i class="fas fa-archive"></i> Archives
        </a>
        <a href="{{ route('settings.activity-logs') }}" class="btn btn-primary" style="text-decoration: none;">
            <i class="fas fa-history"></i> Activity Logs
        </a>
    </div>

    <div class="page-header">
         <div class="page-actions" style="display: flex; gap: 10px;">
             <a href="{{ route('menu.create') }}" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 8px;">
                 <i class="fas fa-plus"></i> Add Item
             </a>
         </div>
     </div>

    <!-- Filters -->
    <div class="card" style="margin-bottom: 20px;">
        <div class="card-body">
            <form method="GET" action="{{ route('menu.index') }}">
                <div class="form-row">
                    <div class="form-group">
                        <label for="category">Category</label>
                        <select id="category" name="category">
                            <option value="">All Categories</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>
                                    {{ $cat }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status">
                            <option value="">All Statuses</option>
                            <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>Available</option>
                            <option value="unavailable" {{ request('status') === 'unavailable' ? 'selected' : '' }}>Unavailable</option>
                        </select>
                    </div>
                    <div class="form-group" style="display: flex; align-items: flex-end; gap: 10px;">
                        <button type="submit" class="btn btn-primary">Filter</button>
                        <a href="{{ route('menu.index') }}" class="btn btn-secondary">Clear</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Menu Items -->
    <div class="card">
        <div class="card-header">Menu Items List</div>
        <div class="card-body">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Description</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($menuItems as $item)
                            <tr>
                                <td><strong>{{ $item->name }}</strong></td>
                                <td>{{ $item->category }}</td>
                                <td>{{ Str::limit($item->description, 50) }}</td>
                                <td>₱{{ number_format($item->price, 2) }}</td>
                                <td>
                                    <span class="badge badge-{{ $item->status === 'available' ? 'success' : 'danger' }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('menu.edit', $item) }}" class="btn btn-sm btn-secondary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('menu.destroy', $item) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">No menu items found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($menuItems->hasPages())
                 <div class="pagination" style="margin-top: 30px; display: flex; justify-content: center; gap: 5px; flex-wrap: wrap;">
                     {{ $menuItems->links() }}
                 </div>
             @endif
        </div>
    </div>
@endsection
