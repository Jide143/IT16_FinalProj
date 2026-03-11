@extends('layout')

@section('title', 'Archives')
@section('page-title', 'Guest Archives')

@section('content')
    <style>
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

        .filter-group .form-group input {
            width: 100%;
            padding: 11px 14px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .filter-group .form-group input:focus {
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

        .archives-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            border: 2px solid #F0F0F0;
        }

        .archives-card-header {
            background: linear-gradient(135deg, #0E6BA8 0%, #0a4a7d 100%);
            color: white;
            padding: 20px 24px;
            font-size: 16px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .archives-card-header i {
            font-size: 20px;
            opacity: 0.9;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .archives-table {
            width: 100%;
            border-collapse: collapse;
        }

        .archives-table thead {
            background: #F8F9FA;
            border-bottom: 2px solid #E8E8E8;
        }

        .archives-table th {
            padding: 16px 20px;
            text-align: center;
            font-size: 13px;
            font-weight: 700;
            color: #333;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .archives-table tbody tr {
            border-bottom: 1px solid #E8E8E8;
            transition: all 0.2s ease;
        }

        .archives-table tbody tr:hover {
            background: #f9f9f9;
        }

        .archives-table td {
            padding: 16px 20px;
            font-size: 14px;
            color: #333;
            text-align: center;
        }

        .guest-name-archive {
            font-weight: 500;
            color: #333;
        }

        .contact-badge {
            background: #F0F0F0;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            display: inline-block;
        }

        .room-badge {
            background: #E3F2FD;
            color: #0E6BA8;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 700;
            display: inline-block;
        }

        .amount-badge {
            background: #E8F5E9;
            color: #2E7D32;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 700;
            display: inline-block;
        }

        .date-text {
            font-weight: 500;
            color: #555;
        }

        .action-buttons {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        .btn-action {
            padding: 7px 10px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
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

        .btn-action.delete {
            background: #FFEBEE;
            color: #C62828;
        }

        .btn-action.delete:hover {
            background: #C62828;
            color: white;
            transform: translateY(-2px);
        }

        .btn-action.restore {
            background: #C8E6C9;
            color: #2E7D32;
        }

        .btn-action.restore:hover {
            background: #2E7D32;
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
            .archives-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .filter-group {
                flex-direction: column;
            }

            .filter-group .form-group {
                width: 100%;
            }

            .archives-table th,
            .archives-table td {
                padding: 12px 10px;
                font-size: 13px;
            }
        }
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
        <a href="{{ route('menu.index') }}" class="btn btn-primary settings-nav-link" data-section="menu">
            <i class="fas fa-utensils"></i> Menu Items
        </a>
        <a href="{{ route('settings.archives.index') }}" class="btn btn-primary settings-nav-link active" data-section="archives">
            <i class="fas fa-archive"></i> Archives
        </a>
        <a href="{{ route('settings.activity-logs') }}" class="btn btn-primary" style="text-decoration: none;">
            <i class="fas fa-history"></i> Activity Logs
        </a>
    </div>

    <!-- Filters -->
    <div class="filter-card">
        <div class="filter-title">
            <i class="fas fa-filter"></i>
            Filter Archives
        </div>
        <form method="GET" action="{{ route('settings.archives.index') }}">
            <div class="filter-group">
                <div class="form-group">
                    <label for="guest_name">Guest Name</label>
                    <input type="text" id="guest_name" name="guest_name" placeholder="Search guest name..." value="{{ request('guest_name') }}">
                </div>
                <div class="form-group">
                    <label for="start_date">From Date</label>
                    <input type="date" id="start_date" name="start_date" value="{{ request('start_date') }}">
                </div>
                <div class="form-group">
                    <label for="end_date">To Date</label>
                    <input type="date" id="end_date" name="end_date" value="{{ request('end_date') }}">
                </div>
                <div class="filter-buttons">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Filter
                    </button>
                    <a href="{{ route('settings.archives.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Clear
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Archives Table -->
    <div class="archives-card">
        <div class="archives-card-header">
            <i class="fas fa-box"></i>
            Archived Guest Records
        </div>
        <div class="table-wrapper">
            <table class="archives-table">
                <thead>
                    <tr>
                        <th>Guest Name</th>
                        <th>Contact</th>
                        <th>Room</th>
                        <th>Check-in</th>
                        <th>Check-out</th>
                        <th>Room Charge</th>
                        <th>Dining Orders</th>
                        <th>Transactions</th>
                        <th>Total Amount</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($archives as $archive)
                        <tr>
                            <td class="guest-name-archive">{{ $archive->guest_first_name }} {{ $archive->guest_last_name }}</td>
                            <td><span class="contact-badge"><i class="fas fa-phone"></i> {{ $archive->guest_phone }}</span></td>
                            <td><span class="room-badge">{{ $archive->room_number }}</span></td>
                            <td><span class="date-text">{{ $archive->check_in_date->format('M d, Y') }}</span></td>
                            <td><span class="date-text">{{ $archive->check_out_date->format('M d, Y') }}</span></td>
                            <td><span class="amount-badge">₱{{ number_format($archive->total_room_charge, 2) }}</span></td>
                            <td>
                                <span class="badge badge-info">
                                    {{ $archive->dining_orders_count }} (₱{{ number_format($archive->dining_orders_total, 2) }})
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-info">
                                    {{ $archive->transactions_count }} (₱{{ number_format($archive->transactions_total, 2) }})
                                </span>
                            </td>
                            <td><span class="amount-badge">₱{{ number_format($archive->total_amount, 2) }}</span></td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('settings.archives.show', $archive) }}" class="btn-action view" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <form action="{{ route('reservations.restore', $archive->reservation_id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn-action restore" title="Restore to Reservations">
                                            <i class="fas fa-undo"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('settings.archives.destroy', $archive) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure? This cannot be undone.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action delete" title="Delete Archive">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10">
                                <div class="empty-state">
                                    <i class="fas fa-inbox"></i>
                                    <p>No archived records found</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination">
            {{ $archives->links() }}
        </div>
    </div>
@endsection
