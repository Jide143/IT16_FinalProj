@extends('layout')

@section('title', 'Reservations')
@section('page-title', 'Reservations')

@section('content')
    <style>
        .reservations-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            gap: 20px;
        }

        .reservations-header h1 {
            font-size: 28px;
            font-weight: 700;
            color: #1a1a1a;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .reservations-header i {
            font-size: 32px;
            color: #0E6BA8;
        }

        .new-reservation-btn {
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

        .new-reservation-btn:hover {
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

        .filter-group .form-group input,
        .filter-group .form-group select {
            width: 100%;
            padding: 11px 14px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .filter-group .form-group input:focus,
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

        .reservations-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            border: 2px solid #F0F0F0;
        }

        .reservations-card-header {
            background: linear-gradient(135deg, #0E6BA8 0%, #0a4a7d 100%);
            color: white;
            padding: 20px 24px;
            font-size: 16px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .reservations-card-header i {
            font-size: 20px;
            opacity: 0.9;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .reservations-table {
            width: 100%;
            border-collapse: collapse;
        }

        .reservations-table thead {
            background: #F8F9FA;
            border-bottom: 2px solid #E8E8E8;
        }

        .reservations-table th {
            padding: 16px 20px;
            text-align: center;
            font-size: 13px;
            font-weight: 700;
            color: #333;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .reservations-table tbody tr {
            border-bottom: 1px solid #E8E8E8;
            transition: all 0.2s ease;
        }

        .reservations-table tbody tr:hover {
            background: #f9f9f9;
        }

        .reservations-table td {
            padding: 16px 20px;
            font-size: 14px;
            color: #333;
            text-align: center;
        }

        .reservation-code {
            font-weight: 700;
            color: #0E6BA8;
        }

        .guest-name {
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

        .room-number {
            background: #E3F2FD;
            color: #0E6BA8;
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

        .status-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-badge.reserved {
            background: #FFF3CD;
            color: #856404;
        }

        .status-badge.checked_in {
            background: #C8E6C9;
            color: #2E7D32;
        }

        .status-badge.checked_out {
            background: #E3F2FD;
            color: #1565C0;
        }

        .status-badge.cancelled {
            background: #FFEBEE;
            color: #C62828;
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

        .btn-action.checkin {
            background: #C8E6C9;
            color: #2E7D32;
        }

        .btn-action.checkin:hover {
            background: #2E7D32;
            color: white;
            transform: translateY(-2px);
        }

        .btn-action.checkout {
            background: #FFE0B2;
            color: #E65100;
        }

        .btn-action.checkout:hover {
            background: #E65100;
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

        .btn-action.archive {
            background: #F3E5F5;
            color: #7B1FA2;
        }

        .btn-action.archive:hover {
            background: #7B1FA2;
            color: white;
            transform: translateY(-2px);
        }

        .balance-badge {
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            display: inline-block;
        }

        .balance-paid {
            background: #C8E6C9;
            color: #2E7D32;
        }

        .balance-pending {
            background: #FFE0B2;
            color: #E65100;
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
            .reservations-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .filter-group {
                flex-direction: column;
            }

            .filter-group .form-group {
                width: 100%;
            }

            .reservations-table th,
            .reservations-table td {
                padding: 12px 10px;
                font-size: 13px;
            }
        }
    </style>

    <div class="reservations-header">
        <h1>
            <i class="fas fa-calendar-alt"></i>
            Reservations
        </h1>
        <a href="{{ route('reservations.create') }}" class="new-reservation-btn">
            <i class="fas fa-plus"></i> New Reservation
        </a>
    </div>

    <!-- Filters -->
    <div class="filter-card">
        <div class="filter-title">
            <i class="fas fa-filter"></i>
            Filter Reservations
        </div>
        <form method="GET" action="{{ route('reservations.index') }}">
            <div class="filter-group">
                <div class="form-group">
                    <label for="date">Check-in Date</label>
                    <input type="date" id="date" name="date" value="{{ request('date') }}">
                </div>
                <div class="form-group">
                    <label for="room_type">Room Type</label>
                    <select id="room_type" name="room_type">
                        <option value="">All Room Types</option>
                        @foreach($roomTypes as $type)
                            <option value="{{ $type->id }}" {{ request('room_type') == $type->id ? 'selected' : '' }}>
                                {{ $type->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="">All Statuses</option>
                        <option value="reserved" {{ request('status') === 'reserved' ? 'selected' : '' }}>Reserved</option>
                        <option value="checked_in" {{ request('status') === 'checked_in' ? 'selected' : '' }}>Checked In</option>
                        <option value="checked_out" {{ request('status') === 'checked_out' ? 'selected' : '' }}>Checked Out</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <div class="filter-buttons">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Filter
                    </button>
                    <a href="{{ route('reservations.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Clear
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Reservations Table -->
    <div class="reservations-card">
        <div class="reservations-card-header">
            <i class="fas fa-list"></i>
            Reservation List
        </div>
        <div class="table-wrapper">
            <table class="reservations-table">
                <thead>
                    <tr>
                        <th>Reservation Code</th>
                        <th>Guest Name</th>
                        <th>Contact</th>
                        <th>Room</th>
                        <th>Check-in</th>
                        <th>Check-out</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reservations as $reservation)
                        <tr>
                            <td><span class="reservation-code">#{{ $reservation->reservation_code }}</span></td>
                            <td class="guest-name"> {{ $reservation->guest_first_name }} {{ $reservation->guest_last_name }}</td>
                            <td><span class="contact-badge"><i class="fas fa-phone"></i> {{ $reservation->guest_phone }}</span></td>
                            <td><span class="room-number">{{ $reservation->room->room_number }}</span></td>
                            <td><span class="date-text"> {{ $reservation->check_in->format('M d, Y') }}</span></td>
                            <td><span class="date-text"> {{ $reservation->check_out->format('M d, Y') }}</span></td>
                            <td>
                                <span class="status-badge {{ $reservation->status }}">
                                    {{ ucfirst(str_replace('_', ' ', $reservation->status)) }}
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('reservations.show', $reservation) }}" class="btn-action view" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if($reservation->status === 'reserved')
                                        <form action="{{ route('reservations.check-in', $reservation) }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn-action checkin" title="Check In">
                                                <i class="fas fa-sign-in-alt"></i>
                                            </button>
                                        </form>
                                    @elseif($reservation->status === 'checked_in')
                                        @if($reservation->remaining_balance > 0)
                                            <button class="btn-action checkout" style="opacity: 0.5; cursor: not-allowed;" title="Outstanding balance: ₱{{ number_format($reservation->remaining_balance, 2) }}" disabled>
                                                <i class="fas fa-sign-out-alt"></i>
                                            </button>
                                        @else
                                            <form action="{{ route('reservations.check-out', $reservation) }}" method="POST" style="display: inline;">
                                                @csrf
                                                <button type="submit" class="btn-action checkout" title="Check Out">
                                                    <i class="fas fa-sign-out-alt"></i>
                                                </button>
                                            </form>
                                        @endif
                                    @elseif($reservation->status === 'checked_out')
                                        <form action="{{ route('reservations.archive', $reservation) }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn-action archive" title="Archive">
                                                <i class="fas fa-archive"></i>
                                            </button>
                                        </form>
                                    @endif
                                    @if($reservation->status !== 'checked_out')
                                        <a href="{{ route('reservations.edit', $reservation) }}" class="btn-action edit" title="Edit Reservation">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="empty-state">
                                    <i class="fas fa-inbox"></i>
                                    <p>No reservations found</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination">
            {{ $reservations->links() }}
        </div>
    </div>
@endsection
