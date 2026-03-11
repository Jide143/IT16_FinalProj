@extends('layout')

@section('title', 'Manage Add-ons')
@section('page-title', 'System Settings')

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

        .card {
            background: white;
            border-radius: 12px;
            border: 1px solid #E0E0E0;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .card-header {
            background: #F8F9FA;
            padding: 20px;
            border-bottom: 1px solid #E0E0E0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-header span {
            font-size: 18px;
            font-weight: 700;
            color: var(--dark-gray);
        }

        .card-body {
            padding: 25px;
        }

        .btn-sm {
            padding: 10px 18px;
            font-size: 12px;
            font-weight: 600;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-primary {
            background: var(--ocean-blue);
            color: white;
        }

        .btn-primary:hover {
            background: #0a4a7d;
            box-shadow: 0 2px 8px rgba(14, 107, 168, 0.3);
        }

        .add-ons-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }

        .add-on-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            border: 2px solid #E0E0E0;
            transition: all 0.3s ease;
        }

        .add-on-card:hover {
            border-color: var(--ocean-blue);
            box-shadow: 0 4px 12px rgba(14, 107, 168, 0.15);
            transform: translateY(-2px);
        }

        .add-on-header {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 15px;
        }

        .add-on-icon-circle {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, #E3F2FD 0%, #F3E5F5 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 24px;
            color: var(--ocean-blue);
        }

        .add-on-info {
            flex: 1;
        }

        .add-on-title {
            font-size: 15px;
            font-weight: 700;
            color: var(--dark-gray);
            margin-bottom: 4px;
        }

        .add-on-category {
            font-size: 11px;
            color: #999;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
        }

        .add-on-price {
            font-size: 26px;
            font-weight: 800;
            color: var(--aqua-green);
            margin: 12px 0;
        }

        .add-on-description {
            font-size: 13px;
            color: #666;
            margin-bottom: 15px;
            line-height: 1.5;
        }

        .add-on-status {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .add-on-status.active {
            background: #E8F5E9;
            color: #2E7D32;
        }

        .add-on-status.inactive {
            background: #FFEBEE;
            color: #C62828;
        }

        .add-on-actions {
            display: flex;
            gap: 8px;
            padding-top: 15px;
            border-top: 1px solid #E0E0E0;
        }

        .btn-edit {
            background: var(--ocean-blue);
            color: white;
            flex: 1;
            text-align: center;
        }

        .btn-edit:hover {
            background: #0a4a7d;
        }

        .btn-delete {
            background: #E74C3C;
            color: white;
            flex: 1;
            text-align: center;
        }

        .btn-delete:hover {
            background: #C0392B;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }

        .empty-state i {
            font-size: 64px;
            color: #DDD;
            margin-bottom: 20px;
        }

        .empty-state h3 {
            color: var(--dark-gray);
            margin-bottom: 10px;
            font-size: 18px;
        }

        .empty-state p {
            margin-bottom: 20px;
            color: #999;
        }

        .pagination {
            margin-top: 30px;
            display: flex;
            justify-content: center;
            gap: 5px;
        }

        .pagination a,
        .pagination span {
            padding: 8px 12px;
            border: 1px solid #DDD;
            border-radius: 4px;
            font-size: 13px;
            text-decoration: none;
            color: var(--ocean-blue);
        }

        .pagination a:hover {
            background: #F5F5F5;
        }

        .pagination span.active {
            background: var(--ocean-blue);
            color: white;
            border-color: var(--ocean-blue);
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
        <a href="{{ route('menu.index') }}" class="btn btn-primary">
            <i class="fas fa-utensils"></i> Menu Items
        </a>
        <a href="{{ route('settings.archives.index') }}" class="btn btn-primary">
            <i class="fas fa-archive"></i> Archives
        </a>
        <a href="{{ route('settings.activity-logs') }}" class="btn btn-primary">
            <i class="fas fa-history"></i> Activity Logs
        </a>
        <a href="{{ route('settings.index-add-ons') }}" class="btn btn-primary settings-nav-link active" data-section="add-ons">
            <i class="fas fa-gift"></i> Room Add-ons
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <span>Room Add-ons</span>
            <a href="{{ route('settings.create-add-ons') }}" class="btn-sm btn-primary">
                <i class="fas fa-plus"></i> Add Add-on
            </a>
        </div>
        <div class="card-body">
            @if($addOns->count() > 0)
                <div class="add-ons-container">
                    @foreach($addOns as $addOn)
                        <div class="add-on-card">
                            <div class="add-on-header">
                                <div class="add-on-icon-circle">
                                    <i class="{{ $addOn->icon }}"></i>
                                </div>
                                <div class="add-on-info">
                                    <div class="add-on-title">{{ $addOn->name }}</div>
                                    <div class="add-on-category">{{ $addOn->category }}</div>
                                </div>
                            </div>

                            <div class="add-on-price">₱{{ number_format($addOn->price, 2) }}</div>
                            
                            @if($addOn->description)
                                <div class="add-on-description">{{ $addOn->description }}</div>
                            @endif

                            <span class="add-on-status {{ $addOn->is_active ? 'active' : 'inactive' }}">
                                {{ $addOn->is_active ? 'Active' : 'Inactive' }}
                            </span>

                            <div class="add-on-actions">
                                <a href="{{ route('settings.edit-add-ons', $addOn) }}" class="btn-sm btn-edit">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('settings.destroy-add-ons', $addOn) }}" method="POST" style="flex: 1; margin: 0;" onsubmit="return confirm('Are you sure you want to delete this add-on?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-sm btn-delete" style="width: 100%; margin: 0; border: none;">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="pagination">
                    {{ $addOns->links() }}
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-gift"></i>
                    <h3>No Add-ons Yet</h3>
                    <p>Create your first add-on to offer guests additional amenities and services.</p>
                    <a href="{{ route('settings.create-add-ons') }}" class="btn-sm btn-primary">
                        <i class="fas fa-plus"></i> Create First Add-on
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection
