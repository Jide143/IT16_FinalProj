@extends('layout')

@section('title', 'Admin Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    <style>
        .dashboard-header {
            margin-bottom: 30px;
        }

        .dashboard-header h1 {
            font-size: 28px;
            font-weight: 700;
            color: #1a1a1a;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .dashboard-header i {
            font-size: 32px;
            color: #0E6BA8;
        }

        .summary-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .summary-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            border: 2px solid #F0F0F0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .summary-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #0E6BA8, #0a4a7d);
        }

        .summary-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(14, 107, 168, 0.15);
            border-color: #0E6BA8;
        }

        .summary-card.green::before {
            background: linear-gradient(90deg, #1ABC9C, #16A085);
        }

        .summary-card-label {
            font-size: 13px;
            color: #666;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
        }

        .summary-card-value {
            font-size: 36px;
            font-weight: 800;
            color: #0E6BA8;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .summary-card.green .summary-card-value {
            color: #1ABC9C;
        }

        .summary-card-icon {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 28px;
            opacity: 0.15;
            color: #0E6BA8;
        }

        .summary-card.green .summary-card-icon {
            color: #1ABC9C;
        }

        .room-status-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            border: 2px solid #F0F0F0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
        }

        .room-status-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            padding-bottom: 16px;
            border-bottom: 2px solid #F0F0F0;
        }

        .room-status-header h3 {
            font-size: 18px;
            font-weight: 700;
            color: #333;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .room-status-header i {
            font-size: 22px;
            color: #0E6BA8;
        }

        .room-status-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 16px;
        }

        .status-item {
            padding: 18px;
            border-radius: 10px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .status-item::before {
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

        .status-item:hover::before {
            background: rgba(0, 0, 0, 0.05);
        }

        .status-item > * {
            position: relative;
            z-index: 1;
        }

        .status-item.available {
            background: linear-gradient(135deg, #1ABC9C 0%, #16A085 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(26, 188, 156, 0.3);
        }

        .status-item.available:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(26, 188, 156, 0.4);
        }

        .status-item.reserved {
            background: linear-gradient(135deg, #0E6BA8 0%, #0a4a7d 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(14, 107, 168, 0.3);
        }

        .status-item.reserved:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(14, 107, 168, 0.4);
        }

        .status-item.occupied {
            background: linear-gradient(135deg, #E74C3C 0%, #C0392B 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(231, 76, 60, 0.3);
        }

        .status-item.occupied:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(231, 76, 60, 0.4);
        }

        .status-item.cleaning {
            background: linear-gradient(135deg, #F39C12 0%, #D68910 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(243, 156, 18, 0.3);
        }

        .status-item.cleaning:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(243, 156, 18, 0.4);
        }

        .status-item.maintenance {
            background: linear-gradient(135deg, #9B59B6 0%, #8E44AD 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(155, 89, 182, 0.3);
        }

        .status-item.maintenance:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(155, 89, 182, 0.4);
        }

        .status-item.total {
            background: linear-gradient(135deg, #34495E 0%, #2C3E50 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(52, 73, 94, 0.3);
        }

        .status-item.total:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(52, 73, 94, 0.4);
        }

        .status-label {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            opacity: 0.9;
            margin-bottom: 8px;
            letter-spacing: 0.5px;
        }

        .status-value {
            font-size: 32px;
            font-weight: 800;
        }

        .status-icon {
            font-size: 18px;
            margin-bottom: 8px;
        }

        .charts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .chart-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            border: 2px solid #F0F0F0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .chart-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            padding-bottom: 16px;
            border-bottom: 2px solid #F0F0F0;
        }

        .chart-header h3 {
            font-size: 16px;
            font-weight: 700;
            color: #333;
            margin: 0;
        }

        .chart-header i {
            font-size: 20px;
            color: #0E6BA8;
        }

        .data-card {
            background: white;
            border-radius: 12px;
            padding: 0;
            border: 2px solid #F0F0F0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            margin-bottom: 30px;
        }

        .data-card-header {
            background: linear-gradient(135deg, #0E6BA8 0%, #0a4a7d 100%);
            color: white;
            padding: 20px 24px;
            font-size: 16px;
            font-weight: 700;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .data-card-header i {
            font-size: 20px;
            opacity: 0.9;
        }

        .view-all-btn {
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 600;
            border-radius: 6px;
            border: none;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
        }

        .view-all-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .dashboard-table {
            width: 100%;
            border-collapse: collapse;
        }

        .dashboard-table thead {
            background: #F8F9FA;
            border-bottom: 2px solid #E8E8E8;
        }

        .dashboard-table th {
            padding: 16px 20px;
            text-align: center;
            font-size: 13px;
            font-weight: 700;
            color: #333;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .dashboard-table tbody tr {
            border-bottom: 1px solid #E8E8E8;
            transition: all 0.2s ease;
        }

        .dashboard-table tbody tr:hover {
            background: #f9f9f9;
        }

        .dashboard-table td {
            padding: 16px 20px;
            font-size: 14px;
            color: #333;
            text-align: center;
        }

        .reservation-code {
            font-weight: 700;
            color: #0E6BA8;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .status-badge.checked_in {
            background: #C8E6C9;
            color: #2E7D32;
        }

        .status-badge.reserved {
            background: #FFF3CD;
            color: #856404;
        }

        .status-badge.checked_out {
            background: #E3F2FD;
            color: #1565C0;
        }

        .action-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            background: #E3F2FD;
            color: #0E6BA8;
        }

        .view-btn {
            padding: 8px 12px;
            border-radius: 6px;
            border: none;
            background: #E3F2FD;
            color: #0E6BA8;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
        }

        .view-btn:hover {
            background: #0E6BA8;
            color: white;
            transform: translateY(-2px);
        }

        .empty-state {
            padding: 40px 20px;
            text-align: center;
            color: #999;
        }

        .data-card-body {
            padding: 24px;
        }

        .pagination-wrapper {
            margin-top: 20px;
            display: flex;
            justify-content: center;
            padding: 20px;
            border-top: 2px solid #F0F0F0;
        }

        @media (max-width: 768px) {
            .summary-cards {
                grid-template-columns: 1fr;
            }

            .room-status-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .charts-grid {
                grid-template-columns: 1fr;
            }

            .dashboard-table th,
            .dashboard-table td {
                padding: 12px 10px;
                font-size: 13px;
            }
        }
    </style>

    <div class="dashboard-header">
        <h1>
            <i class="fas fa-chart-line"></i>
            Dashboard
        </h1>
    </div>

    <!-- Summary Cards -->
    <div class="summary-cards">
        <div class="summary-card">
            <div class="summary-card-label"> Total Reservations Today</div>
            <div class="summary-card-value">{{ $totalReservationsToday }}</div>
            <i class="fas fa-calendar summary-card-icon"></i>
        </div>

        <div class="summary-card green">
            <div class="summary-card-label"> Guests Checked In</div>
            <div class="summary-card-value">{{ $guestsCheckedIn }}</div>
            <i class="fas fa-check-circle summary-card-icon"></i>
        </div>

        <div class="summary-card green">
            <div class="summary-card-label"> Total Income Today</div>
            <div class="summary-card-value">₱{{ number_format($totalIncomeToday, 2) }}</div>
            <i class="fas fa-money-bill summary-card-icon"></i>
        </div>
    </div>

    <!-- Room Status Overview -->
    <div class="room-status-card">
        <div class="room-status-header">
            <h3>
                <i class="fas fa-th"></i>
                Room Status Overview
            </h3>
            <a href="{{ route('rooms.index') }}" class="view-all-btn">
                <i class="fas fa-door-open"></i> View All Rooms
            </a>
        </div>
        <div class="room-status-grid">
            <div class="status-item available">
                <div class="status-icon"><i class="fas fa-check-circle"></i></div>
                <div class="status-label">Available</div>
                <div class="status-value">{{ $availableRooms }}</div>
            </div>

            <div class="status-item reserved">
                <div class="status-icon"><i class="fas fa-calendar-check"></i></div>
                <div class="status-label">Reserved</div>
                <div class="status-value">{{ $reservedRooms }}</div>
            </div>

            <div class="status-item occupied">
                <div class="status-icon"><i class="fas fa-door-open"></i></div>
                <div class="status-label">Occupied</div>
                <div class="status-value">{{ $occupiedRooms }}</div>
            </div>

            <div class="status-item cleaning">
                <div class="status-icon"><i class="fas fa-broom"></i></div>
                <div class="status-label">Cleaning</div>
                <div class="status-value">{{ $cleaningRooms }}</div>
            </div>

            <div class="status-item maintenance">
                <div class="status-icon"><i class="fas fa-tools"></i></div>
                <div class="status-label">Maintenance</div>
                <div class="status-value">{{ $maintenanceRooms }}</div>
            </div>

            <div class="status-item total">
                <div class="status-icon"><i class="fas fa-building"></i></div>
                <div class="status-label">Total Rooms</div>
                <div class="status-value">{{ $totalRooms }}</div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="charts-grid">
        <!-- Weekly Income Chart -->
        <div class="chart-card">
            <div class="chart-header">
                <i class="fas fa-chart-line"></i>
                <h3>Weekly Income</h3>
            </div>
            <canvas id="weeklyIncomeChart"></canvas>
        </div>

        <!-- Income by Category -->
        <div class="chart-card">
            <div class="chart-header">
                <i class="fas fa-chart-pie"></i>
                <h3>Income by Category</h3>
            </div>
            <canvas id="incomeCategoryChart"></canvas>
        </div>
    </div>

    <!-- Recent Reservations -->
    <div class="data-card">
        <div class="data-card-header">
            <span><i class="fas fa-calendar-alt"></i> Recent Reservations</span>
            <a href="{{ route('reservations.index') }}" class="view-all-btn">
                <i class="fas fa-list"></i> View All
            </a>
        </div>
        <div class="data-card-body">
            <div class="table-wrapper">
                <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th>Reservation Code</th>
                            <th>Guest Name</th>
                            <th>Room</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentReservations as $reservation)
                            <tr>
                                <td><span class="reservation-code">#{{ $reservation->reservation_code }}</span></td>
                                <td>{{ $reservation->guest_first_name }} {{ $reservation->guest_last_name }}</td>
                                <td>{{ $reservation->room->room_number }}</td>
                                <td>{{ $reservation->check_in->format('M d, Y') }}</td>
                                <td>{{ $reservation->check_out->format('M d, Y') }}</td>
                                <td><strong>₱{{ number_format($reservation->total_amount, 2) }}</strong></td>
                                <td>
                                    <span class="status-badge {{ $reservation->status }}">
                                        {{ ucfirst(str_replace('_', ' ', $reservation->status)) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('reservations.show', $reservation) }}" class="view-btn">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="empty-state">No reservations found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($recentReservations->hasPages())
                <div class="pagination-wrapper">
                    {{ $recentReservations->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
    <script>
        // Weekly Income Chart
        const weeklyCtx = document.getElementById('weeklyIncomeChart').getContext('2d');
        const weeklyLabels = [
            @foreach($weeklyIncome as $record)
                '{{ \Carbon\Carbon::parse($record->date)->format("M d") }}',
            @endforeach
        ];
        const weeklyData = [
            @foreach($weeklyIncome as $record)
                {{ $record->total }},
            @endforeach
        ];

        new Chart(weeklyCtx, {
            type: 'line',
            data: {
                labels: weeklyLabels,
                datasets: [{
                    label: 'Daily Income',
                    data: weeklyData,
                    borderColor: '#0E6BA8',
                    backgroundColor: 'rgba(14, 107, 168, 0.1)',
                    tension: 0.4,
                    fill: true,
                    borderWidth: 2,
                    pointRadius: 5,
                    pointBackgroundColor: '#0E6BA8',
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '₱' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });

        // Income by Category Chart
        const categoryCtx = document.getElementById('incomeCategoryChart').getContext('2d');
        const categoryLabels = [
            @foreach($incomeByCategory as $record)
                '{{ ucfirst(str_replace('_', ' ', $record->category)) }}',
            @endforeach
        ];
        const categoryData = [
            @foreach($incomeByCategory as $record)
                {{ $record->total }},
            @endforeach
        ];

        new Chart(categoryCtx, {
            type: 'doughnut',
            data: {
                labels: categoryLabels,
                datasets: [{
                    data: categoryData,
                    backgroundColor: [
                        '#0E6BA8',
                        '#07C4A8',
                        '#F39C12',
                        '#E74C3C',
                        '#9B59B6',
                        '#1ABC9C',
                    ],
                    borderColor: '#fff',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    </script>
@endsection
