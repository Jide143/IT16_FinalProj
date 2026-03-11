@extends('layout')

@section('title', 'Archives')
@section('page-title', 'Archives')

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

        .tabs-container {
            background: white;
            border-radius: 12px 12px 0 0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            border: 2px solid #F0F0F0;
            border-bottom: none;
            display: flex;
            margin-bottom: 0;
            overflow-x: auto;
        }

        .tab-button {
            flex: 1;
            min-width: 150px;
            padding: 18px 24px;
            border: none;
            background: #F8F9FA;
            color: #666;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border-bottom: 3px solid transparent;
            text-decoration: none;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .tab-button:hover {
            background: #f0f0f0;
        }

        .tab-button.active {
            background: linear-gradient(135deg, #0E6BA8 0%, #0a4a7d 100%);
            color: white;
            border-bottom: 3px solid #0E6BA8;
        }

        .tab-content {
            background: white;
            border-radius: 0 0 12px 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            border: 2px solid #F0F0F0;
            border-top: none;
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .filter-card {
            background: linear-gradient(135deg, #f8fbff 0%, #f0f7ff 100%);
            border: 2px solid #E8F1FB;
            border-radius: 12px;
            padding: 24px;
            margin: 24px;
            margin-bottom: 0;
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

        .table-wrapper {
            overflow-x: auto;
        }

        .archive-table {
            width: 100%;
            border-collapse: collapse;
        }

        .archive-table thead {
            background: #F8F9FA;
            border-bottom: 2px solid #E8E8E8;
        }

        .archive-table th {
            padding: 16px 24px;
            text-align: center;
            font-size: 13px;
            font-weight: 700;
            color: #333;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .archive-table tbody tr {
            border-bottom: 1px solid #E8E8E8;
            transition: all 0.2s ease;
        }

        .archive-table tbody tr:hover {
            background: #f9f9f9;
        }

        .archive-table td {
            padding: 16px 24px;
            font-size: 14px;
            color: #333;
            text-align: center;
        }

        .badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .badge-success {
            background: #E8F5E9;
            color: #2E7D32;
        }

        .badge-info {
            background: #E3F2FD;
            color: #0E6BA8;
        }

        .badge-warning {
            background: #FFF3CD;
            color: #856404;
        }

        .amount {
            font-weight: 700;
            color: #27AE60;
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
            padding: 24px;
            border-top: 2px solid #F0F0F0;
        }

        @media (max-width: 768px) {
            .archives-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .tabs-container {
                flex-direction: column;
            }

            .tab-button {
                min-width: auto;
                width: 100%;
            }

            .filter-group {
                flex-direction: column;
            }

            .filter-group .form-group {
                width: 100%;
            }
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

    <!-- Tabs Navigation -->
    <div class="tabs-container">
        <button class="tab-button active" onclick="switchTab('guest-archives')">
            <i class="fas fa-users"></i> Guest Archives
        </button>
        <button class="tab-button" onclick="switchTab('dining-archives')">
            <i class="fas fa-utensils"></i> Dining Orders
        </button>
        <button class="tab-button" onclick="switchTab('housekeeping-archives')">
            <i class="fas fa-broom"></i> Housekeeping
        </button>
    </div>

    <!-- Guest Archives Tab -->
    <div id="guest-archives" class="tab-content active">
        <div class="filter-card">
            <div class="filter-title">
                <i class="fas fa-filter"></i>
                Filter Guest Archives
            </div>
            <form method="GET" action="{{ route('settings.archives.index') }}">
                <input type="hidden" name="tab" value="guest">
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

        <div class="table-wrapper">
            <table class="archive-table">
                <thead>
                    <tr>
                        <th>Guest Name</th>
                        <th>Contact</th>
                        <th>Room</th>
                        <th>Check-in</th>
                        <th>Check-out</th>
                        <th>Total Amount</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($guestArchives as $archive)
                        <tr>
                            <td>{{ $archive->guest_first_name }} {{ $archive->guest_last_name }}</td>
                            <td><span class="badge badge-info">{{ $archive->guest_phone }}</span></td>
                            <td><span class="badge badge-info">{{ $archive->room_number }}</span></td>
                            <td>{{ $archive->check_in_date->format('M d, Y') }}</td>
                            <td>{{ $archive->check_out_date->format('M d, Y') }}</td>
                            <td><span class="amount">₱{{ number_format($archive->total_amount, 2) }}</span></td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('settings.archives.show', $archive) }}" class="btn-action view" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <form action="{{ route('settings.archives.destroy', $archive) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure?');">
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
                            <td colspan="7">
                                <div class="empty-state">
                                    <i class="fas fa-inbox"></i>
                                    <p>No guest archives found</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination">
            {{ $guestArchives->links() }}
        </div>
    </div>

    <!-- Dining Orders Archive Tab -->
    <div id="dining-archives" class="tab-content">
        <div class="filter-card">
            <div class="filter-title">
                <i class="fas fa-filter"></i>
                Filter Dining Order Archives
            </div>
            <form method="GET" action="{{ route('settings.archives.index') }}">
                <input type="hidden" name="tab" value="dining">
                <div class="filter-group">
                    <div class="form-group">
                        <label for="dining_guest_name">Guest Name</label>
                        <input type="text" id="dining_guest_name" name="guest_name" placeholder="Search guest name..." value="{{ request('guest_name') }}">
                    </div>
                    <div class="form-group">
                        <label for="order_code">Order Code</label>
                        <input type="text" id="order_code" name="order_code" placeholder="Search order code..." value="{{ request('order_code') }}">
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

        <div class="table-wrapper">
            <table class="archive-table">
                <thead>
                    <tr>
                        <th>Order Code</th>
                        <th>Guest Name</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Archived On</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($diningArchives as $order)
                        <tr>
                            <td><span class="badge badge-info">#{{ $order->order_code }}</span></td>
                            <td>
                                @if($order->guest_first_name && $order->guest_last_name)
                                    {{ $order->guest_first_name }} {{ $order->guest_last_name }}
                                @else
                                    Walk-in Guest
                                @endif
                            </td>
                            <td>
                                @php
                                    $itemCount = is_array($order->items_json) ? count($order->items_json) : (is_string($order->items_json) ? count(json_decode($order->items_json, true)) : 0);
                                @endphp
                                {{ $itemCount }} items
                            </td>
                            <td><span class="amount">₱{{ number_format($order->total_amount, 2) }}</span></td>
                            <td>{{ $order->archived_at->format('M d, Y h:i A') }}</td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('settings.archived-dining-orders.show', $order) }}" class="btn-action view" title="View Order">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <form action="{{ route('settings.archived-dining-orders.destroy', $order) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure?');">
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
                            <td colspan="6">
                                <div class="empty-state">
                                    <i class="fas fa-inbox"></i>
                                    <p>No archived dining orders found</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination">
            {{ $diningArchives->links() }}
        </div>
    </div>

    <!-- Housekeeping Archive Tab -->
    <div id="housekeeping-archives" class="tab-content">
        <div class="filter-card">
            <div class="filter-title">
                <i class="fas fa-filter"></i>
                Filter Housekeeping Archives
            </div>
            <form method="GET" action="{{ route('settings.archives.index') }}">
                <input type="hidden" name="tab" value="housekeeping">
                <div class="filter-group">
                    <div class="form-group">
                        <label for="hk_room_number">Room Number</label>
                        <input type="text" id="hk_room_number" name="room_number" placeholder="Search room number..." value="{{ request('room_number') }}">
                    </div>
                    <div class="form-group">
                        <label for="hk_type">Type</label>
                        <input type="text" id="hk_type" name="type" placeholder="Search type..." value="{{ request('type') }}">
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

        <div class="table-wrapper">
            <table class="archive-table">
                <thead>
                    <tr>
                        <th>Request Code</th>
                        <th>Room</th>
                        <th>Type</th>
                        <th>Priority</th>
                        <th>Assigned To</th>
                        <th>Archived On</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($housekeepingArchives as $request)
                        <tr>
                            <td><span class="badge badge-info">#{{ $request->request_code }}</span></td>
                            <td><span class="badge badge-info">{{ $request->room_number }}</span></td>
                            <td>{{ ucfirst($request->type) }}</td>
                            <td>
                                <span class="badge badge-{{ strtolower($request->priority) === 'high' ? 'warning' : 'success' }}">
                                    {{ ucfirst($request->priority) }}
                                </span>
                            </td>
                            <td>{{ $request->assigned_to_name ?? 'Unassigned' }}</td>
                            <td>{{ $request->archived_at->format('M d, Y h:i A') }}</td>
                            <td>
                                <div class="action-buttons">
                                    <form action="{{ route('settings.archived-housekeeping.destroy', $request) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure?');">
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
                            <td colspan="7">
                                <div class="empty-state">
                                    <i class="fas fa-inbox"></i>
                                    <p>No archived housekeeping requests found</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination">
            {{ $housekeepingArchives->links() }}
        </div>
    </div>

    <script>
        function switchTab(tabName) {
            // Hide all tabs
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });

            // Remove active class from all buttons
            document.querySelectorAll('.tab-button').forEach(btn => {
                btn.classList.remove('active');
            });

            // Show selected tab
            document.getElementById(tabName).classList.add('active');

            // Add active class to clicked button
            event.target.closest('.tab-button').classList.add('active');

            // Update URL without page reload
            const tabMap = {
                'guest-archives': 'guest',
                'dining-archives': 'dining',
                'housekeeping-archives': 'housekeeping'
            };
            window.history.replaceState({}, '', `{{ route('settings.archives.index') }}?tab=${tabMap[tabName]}`);
        }

        // Set active tab based on query parameter
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const tab = urlParams.get('tab');
            if (tab) {
                const tabMap = {
                    'guest': 'guest-archives',
                    'dining': 'dining-archives',
                    'housekeeping': 'housekeeping-archives'
                };
                if (tabMap[tab]) {
                    document.getElementById(tabMap[tab]).classList.add('active');
                    document.querySelectorAll('.tab-button').forEach(btn => {
                        btn.classList.remove('active');
                    });
                    const buttons = document.querySelectorAll('.tab-button');
                    const tabIndex = Object.values(tabMap).indexOf(tabMap[tab]);
                    if (buttons[tabIndex]) {
                        buttons[tabIndex].classList.add('active');
                    }
                }
            }
        });
    </script>
@endsection
