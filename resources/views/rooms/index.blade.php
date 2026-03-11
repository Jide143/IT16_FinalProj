@extends('layout')

@section('title', 'Rooms Management')
@section('page-title', 'Rooms')

@section('content')
    <style>
        .rooms-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            gap: 20px;
        }

        .rooms-header h1 {
            font-size: 28px;
            font-weight: 700;
            color: #1a1a1a;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .rooms-header i {
            font-size: 32px;
            color: #0E6BA8;
        }

        .add-room-btn {
            padding: 12px 28px;
            font-size: 15px;
            font-weight: 700;
            border-radius: 8px;
            border: none;
            background: linear-gradient(135deg, #0E6BA8 0%, #0a4a7d 100%);
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .add-room-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(14, 107, 168, 0.3);
        }

        .filter-card {
            background: linear-gradient(135deg, #f8fbff 0%, #f0f7ff 100%);
            border: 2px solid #E8F1FB;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 24px;
            transition: all 0.3s ease;
        }

        .filter-card:hover {
            border-color: #0E6BA8;
            box-shadow: 0 4px 12px rgba(14, 107, 168, 0.08);
        }

        .filter-title {
            font-size: 14px;
            font-weight: 700;
            color: #333;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .filter-title i {
            color: #0E6BA8;
            font-size: 16px;
        }

        .filter-group {
            display: flex;
            gap: 16px;
            align-items: flex-end;
            flex-wrap: wrap;
        }

        .filter-group .form-group {
            margin-bottom: 0;
            flex: 1;
            min-width: 200px;
        }

        .filter-group .form-group label {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            color: #666;
            margin-bottom: 8px;
            display: block;
        }

        .filter-group .form-group select {
            width: 100%;
            padding: 11px 14px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .filter-group .form-group select:focus {
            border-color: #0E6BA8;
            box-shadow: 0 0 0 3px rgba(14, 107, 168, 0.1);
            outline: none;
        }

        .filter-buttons {
            display: flex;
            gap: 10px;
        }

        .filter-buttons .btn {
            padding: 11px 24px;
            font-size: 14px;
            font-weight: 600;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .filter-buttons .btn-primary {
            background: linear-gradient(135deg, #0E6BA8 0%, #0a4a7d 100%);
            color: white;
        }

        .filter-buttons .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(14, 107, 168, 0.3);
        }

        .filter-buttons .btn-secondary {
            background: white;
            color: #666;
            border: 2px solid #ddd;
        }

        .filter-buttons .btn-secondary:hover {
            border-color: #999;
            background: #f9f9f9;
        }

        .visual-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 3px solid #0E6BA8;
        }

        .visual-header h3 {
            font-size: 18px;
            font-weight: 700;
            color: #333;
            margin: 0;
        }

        .visual-header i {
            font-size: 22px;
            color: #0E6BA8;
        }

        .room-grid-container {
            margin-bottom: 30px;
            padding: 24px;
            background: white;
            border-radius: 12px;
            border: 2px solid #F0F0F0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .room-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: 12px;
        }

        .room-card {
            padding: 16px;
            border-radius: 10px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            font-weight: 600;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 110px;
            position: relative;
            overflow: hidden;
        }

        .room-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0);
            transition: background 0.3s ease;
            z-index: 0;
        }

        .room-card:hover::before {
            background: rgba(0, 0, 0, 0.05);
        }

        .room-card > * {
            position: relative;
            z-index: 1;
        }

        .room-card.available {
            background: linear-gradient(135deg, #1ABC9C 0%, #16A085 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(26, 188, 156, 0.3);
        }

        .room-card.available:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(26, 188, 156, 0.4);
        }

        .room-card.occupied {
            background: linear-gradient(135deg, #E74C3C 0%, #C0392B 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(231, 76, 60, 0.3);
        }

        .room-card.occupied:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(231, 76, 60, 0.4);
        }

        .room-card.reserved {
            background: linear-gradient(135deg, #F39C12 0%, #D68910 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(243, 156, 18, 0.3);
        }

        .room-card.reserved:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(243, 156, 18, 0.4);
        }

        .room-card.cleaning {
            background: linear-gradient(135deg, #3498DB 0%, #2980B9 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(52, 152, 219, 0.3);
        }

        .room-card.cleaning:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(52, 152, 219, 0.4);
        }

        .room-card.maintenance {
            background: linear-gradient(135deg, #9B59B6 0%, #8E44AD 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(155, 89, 182, 0.3);
        }

        .room-card.maintenance:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(155, 89, 182, 0.4);
        }

        .room-card strong {
            font-size: 24px;
            display: block;
            margin-bottom: 6px;
        }

        .room-card p {
            font-size: 12px;
            margin: 3px 0;
            opacity: 0.95;
        }

        .rooms-table-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            border: 2px solid #F0F0F0;
        }

        .rooms-table-header {
            background: linear-gradient(135deg, #0E6BA8 0%, #0a4a7d 100%);
            color: white;
            padding: 20px 24px;
            font-size: 16px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .rooms-table-header i {
            font-size: 20px;
            opacity: 0.9;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .rooms-table {
            width: 100%;
            border-collapse: collapse;
        }

        .rooms-table thead {
            background: #F8F9FA;
            border-bottom: 2px solid #E8E8E8;
        }

        .rooms-table th {
            padding: 16px 20px;
            text-align: center;
            font-size: 13px;
            font-weight: 700;
            color: #333;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .rooms-table tbody tr {
            border-bottom: 1px solid #E8E8E8;
            transition: all 0.2s ease;
        }

        .rooms-table tbody tr:hover {
            background: #f9f9f9;
        }

        .rooms-table td {
            padding: 16px 20px;
            font-size: 14px;
            color: #333;
            text-align: center;
        }

        .room-number {
            font-weight: 700;
            color: #0E6BA8;
            font-size: 15px;
        }

        .room-type {
            font-weight: 500;
            color: #555;
        }

        .capacity-badge {
            background: #E8F5E9;
            color: #2E7D32;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            display: inline-block;
        }

        .price-badge {
            font-weight: 700;
            color: #27AE60;
            font-size: 15px;
        }

        .status-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-badge.available {
            background: #C8E6C9;
            color: #2E7D32;
        }

        .status-badge.occupied {
            background: #FFEBEE;
            color: #C62828;
        }

        .status-badge.reserved {
            background: #FFF3CD;
            color: #856404;
        }

        .status-badge.cleaning {
            background: #E3F2FD;
            color: #1565C0;
        }

        .status-badge.maintenance {
            background: #F3E5F5;
            color: #6A1B9A;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .btn-action {
            padding: 8px 12px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-action.view {
            background: #E3F2FD;
            color: #0E6BA8;
        }

        .btn-action.view:hover {
            background: #0E6BA8;
            color: white;
            transform: translateY(-2px);
        }

        .btn-action.edit {
            background: #FFF3E0;
            color: #E65100;
        }

        .btn-action.edit:hover {
            background: #E65100;
            color: white;
            transform: translateY(-2px);
        }

        .empty-state {
            padding: 60px 20px;
            text-align: center;
        }

        .empty-state i {
            font-size: 48px;
            color: #DDD;
            margin-bottom: 16px;
        }

        .empty-state p {
            font-size: 16px;
            color: #999;
            margin: 0;
        }

        .pagination {
            padding: 20px 24px;
            border-top: 2px solid #F0F0F0;
        }

        @media (max-width: 768px) {
            .rooms-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .filter-group {
                flex-direction: column;
            }

            .filter-group .form-group {
                width: 100%;
            }

            .room-grid {
                grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
            }

            .rooms-table th,
            .rooms-table td {
                padding: 12px 10px;
                font-size: 13px;
            }
        }
    </style>

    <div class="rooms-header">
        <h1>
            <i class="fas fa-door-open"></i>
            Rooms Management
        </h1>
    </div>

    <!-- Filters -->
    <div class="filter-card">
        <div class="filter-title">
            <i class="fas fa-filter"></i>
            Filter Rooms
        </div>
        <form method="GET" action="{{ route('rooms.index') }}">
            <div class="filter-group">
                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="">All Statuses</option>
                        <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>Available</option>
                        <option value="reserved" {{ request('status') === 'reserved' ? 'selected' : '' }}>Reserved</option>
                        <option value="occupied" {{ request('status') === 'occupied' ? 'selected' : '' }}>Occupied</option>
                        <option value="cleaning" {{ request('status') === 'cleaning' ? 'selected' : '' }}>Cleaning</option>
                        <option value="maintenance" {{ request('status') === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="room_type">Room Type</label>
                    <select id="room_type" name="room_type">
                        <option value="">All Types</option>
                        @foreach($roomTypes as $type)
                            <option value="{{ $type->id }}" {{ request('room_type') == $type->id ? 'selected' : '' }}>
                                {{ $type->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="filter-buttons">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Filter
                    </button>
                    <a href="{{ route('rooms.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Clear
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Room Grid View -->
    <div class="room-grid-container">
        <div class="visual-header">
            <i class="fas fa-th"></i>
            <h3>Visual Room Status</h3>
        </div>
        <div class="room-grid">
            @foreach($allRooms->sortBy(function($room) { return (int)$room->room_number; }) as $room)
                <a href="{{ route('rooms.show', $room) }}" style="text-decoration: none;">
                    <div class="room-card {{ $room->status }}">
                        <strong>{{ $room->room_number }}</strong>
                        <p>{{ ucfirst($room->status) }}</p>
                        <p>{{ $room->roomType->name }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>

    <!-- Rooms Table -->
    <div class="rooms-table-card">
        <div class="rooms-table-header">
            <i class="fas fa-list"></i>
            Rooms List
        </div>
        <div class="table-wrapper">
            <table class="rooms-table">
                <thead>
                    <tr>
                        <th>Room Number</th>
                        <th>Type</th>
                        <th>Floor</th>
                        <th>Capacity</th>
                        <th>Status</th>
                        <th>Rate/Night</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rooms->sortBy(function($room) { return (int)$room->room_number; }) as $room)
                        <tr>
                            <td><span class="room-number">#{{ $room->room_number }}</span></td>
                            <td class="room-type">{{ $room->roomType->name }}</td>
                            <td>Floor {{ $room->floor ?? 'N/A' }}</td>
                            <td><span class="capacity-badge">{{ $room->roomType->capacity }} guests</span></td>
                            <td>
                                <span class="status-badge {{ $room->status }}">
                                    {{ ucfirst($room->status) }}
                                </span>
                            </td>
                            <td><span class="price-badge">₱{{ number_format($room->roomType->price_per_night, 2) }}</span></td>
                            <td>
                                @php
                                    $activeReservation = $room->reservations()
                                        ->whereIn('status', ['pending', 'confirmed', 'checked_in'])
                                        ->first();
                                @endphp
                                <div class="action-buttons">
                                    <a href="{{ route('rooms.show', $room) }}" class="btn-action view" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if(auth()->user()->isAdmin())
                                        <a href="{{ route('rooms.edit', $room) }}" class="btn-action edit" title="Edit Room">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    @else
                                        @if($activeReservation)
                                            <button class="btn-action edit" style="opacity: 0.5; cursor: not-allowed;" disabled title="Room has active reservation - status is locked">
                                                <i class="fas fa-lock"></i>
                                            </button>
                                        @else
                                            <a href="{{ route('rooms.edit', $room) }}" class="btn-action edit" title="Change Room Status">
                                                <i class="fas fa-sync-alt"></i>
                                            </a>
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <i class="fas fa-inbox"></i>
                                    <p>No rooms found</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination">
            {{ $rooms->links() }}
        </div>
    </div>
@endsection
