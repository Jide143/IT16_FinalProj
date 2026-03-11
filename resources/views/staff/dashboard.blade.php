@extends('layout')

@section('title', 'Staff Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    <style>
        .dashboard-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 3px solid var(--ocean-blue);
        }

        .dashboard-header h1 {
            font-size: 28px;
            font-weight: 700;
            color: #1a1a1a;
            margin: 0;
        }

        .dashboard-header i {
            color: var(--ocean-blue);
            font-size: 32px;
        }
    </style>

    <!-- Page Header -->
    <div class="dashboard-header">
        <i class="fas fa-tachometer-alt"></i>
        <h1>Staff Dashboard</h1>
    </div>

    <!-- Summary Cards -->
    <div class="summary-cards">
        <div class="summary-card green">
            <div class="summary-card-label">Available Rooms</div>
            <div class="summary-card-value">{{ $availableRooms }}</div>
            <i class="fas fa-door-open summary-card-icon" style="color: var(--aqua-green);"></i>
        </div>

        <div class="summary-card">
            <div class="summary-card-label">Pending Check-ins</div>
            <div class="summary-card-value">{{ $pendingCheckIns->count() }}</div>
            <i class="fas fa-arrow-right summary-card-icon"></i>
        </div>

        <div class="summary-card red">
            <div class="summary-card-label">Pending Check-outs</div>
            <div class="summary-card-value">{{ $pendingCheckOuts->count() }}</div>
            <i class="fas fa-arrow-left summary-card-icon" style="color: #E74C3C;"></i>
        </div>

        <div class="summary-card" style="border-left-color: #F39C12;">
            <div class="summary-card-label">Rooms Needing Cleaning</div>
            <div class="summary-card-value">{{ $dirtyRoomsCount }}</div>
            <i class="fas fa-broom summary-card-icon" style="color: #F39C12;"></i>
        </div>

        <div class="summary-card" style="border-left-color: #E67E22;">
            <div class="summary-card-label">Pending Maintenance</div>
            <div class="summary-card-value">{{ $pendingMaintenance->count() }}</div>
            <i class="fas fa-tools summary-card-icon" style="color: #E67E22;"></i>
        </div>
    </div>

    <!-- Pending Check-ins -->
    <div class="card">
        <div class="card-header">
            <span>Pending Check-ins</span>
            <a href="{{ route('reservations.index', ['status' => 'reserved']) }}" class="btn btn-sm btn-primary">View All</a>
        </div>
        <div class="card-body">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Guest Name</th>
                            <th>Room</th>
                            <th>Check-in Date</th>
                            <th>Number of Guests</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pendingCheckIns as $reservation)
                            <tr>
                                <td>{{ $reservation->guest_first_name }} {{ $reservation->guest_last_name }}</td>
                                <td>{{ $reservation->room->room_number }}</td>
                                <td>{{ $reservation->check_in->format('M d, Y h:i A') }}</td>
                                <td>{{ $reservation->number_of_guests }}</td>
                                <td>
                                    <form action="{{ route('reservations.check-in', $reservation) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success">
                                            <i class="fas fa-check"></i> Check-in
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">No pending check-ins</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pending Check-outs -->
    <div class="card mt-20">
        <div class="card-header">
            <span>Pending Check-outs</span>
            <a href="{{ route('reservations.index', ['status' => 'checked_in']) }}" class="btn btn-sm btn-primary">View All</a>
        </div>
        <div class="card-body">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Guest Name</th>
                            <th>Room</th>
                            <th>Check-out Date</th>
                            <th>Days Stayed</th>
                            <th>Total Amount</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pendingCheckOuts as $reservation)
                            <tr>
                                <td>{{ $reservation->guest_first_name }} {{ $reservation->guest_last_name }}</td>
                                <td>{{ $reservation->room->room_number }}</td>
                                <td>{{ $reservation->check_out->format('M d, Y h:i A') }}</td>
                                <td>{{ $reservation->check_in->diffInDays($reservation->check_out) }}</td>
                                <td>₱{{ number_format($reservation->total_amount, 2) }}</td>
                                <td>
                                    <form action="{{ route('reservations.check-out', $reservation) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-sign-out-alt"></i> Check-out
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">No pending check-outs</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Rooms Needing Cleaning -->
    <div class="card mt-20">
        <div class="card-header">
            <span>Rooms Needing Cleaning</span>
            <a href="{{ route('rooms.index') }}" class="btn btn-sm btn-primary">View All</a>
        </div>
        <div class="card-body">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Room Number</th>
                            <th>Room Type</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($roomsNeedingCleaning as $room)
                            <tr>
                                <td><strong>{{ $room->room_number }}</strong></td>
                                <td>{{ $room->roomType->type }}</td>
                                <td>
                                    <span class="badge badge-warning">
                                        <i class="fas fa-broom"></i> Needs Cleaning
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('rooms.show', $room) }}" class="btn btn-sm btn-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">No rooms need cleaning</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pending Dining Orders -->
    <div class="card mt-20">
        <div class="card-header">
            <span>Pending Dining Orders</span>
            <a href="{{ route('dining.index') }}" class="btn btn-sm btn-primary">View All</a>
        </div>
        <div class="card-body">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Order Code</th>
                            <th>Reservation</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pendingDiningOrders as $order)
                            <tr>
                                <td><strong>{{ $order->order_code }}</strong></td>
                                <td>
                                    @if($order->reservation)
                                        {{ $order->reservation->guest_first_name }} {{ $order->reservation->guest_last_name }}
                                    @else
                                        Walk-in
                                    @endif
                                </td>
                                <td>₱{{ number_format($order->total_amount, 2) }}</td>
                                <td>
                                    <span class="badge badge-{{ $order->status === 'delivered' ? 'success' : ($order->status === 'preparing' ? 'warning' : 'info') }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('dining.show', $order) }}" class="btn btn-sm btn-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">No pending dining orders</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pending Maintenance -->
    <div class="card mt-20">
        <div class="card-header">
            <span>Pending Maintenance Requests</span>
            <a href="{{ route('maintenance.index') }}" class="btn btn-sm btn-primary">View All</a>
        </div>
        <div class="card-body">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Request Code</th>
                            <th>Room</th>
                            <th>Type</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pendingMaintenance as $request)
                            <tr>
                                <td><strong>{{ $request->request_code }}</strong></td>
                                <td>{{ $request->room->room_number }}</td>
                                <td>{{ $request->type }}</td>
                                <td>
                                    <span class="badge badge-{{ $request->priority === 'urgent' ? 'danger' : ($request->priority === 'high' ? 'warning' : 'info') }}">
                                        {{ ucfirst($request->priority) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-{{ $request->status === 'completed' ? 'success' : 'warning' }}">
                                        {{ ucfirst(str_replace('_', ' ', $request->status)) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('maintenance.show', $request) }}" class="btn btn-sm btn-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">No pending maintenance requests</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
