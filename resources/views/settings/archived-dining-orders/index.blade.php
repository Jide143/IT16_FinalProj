@extends('layout')

@section('title', 'Archived Dining Orders')
@section('page-title', 'Archived Dining Orders')

@section('content')
    <style>
        .archived-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            gap: 20px;
        }

        .archived-header h1 {
            font-size: 28px;
            font-weight: 700;
            color: #1a1a1a;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .archived-header i {
            font-size: 32px;
            color: #0E6BA8;
        }

        .btn-back {
            padding: 12px 28px;
            font-size: 15px;
            font-weight: 600;
            border-radius: 8px;
            border: 2px solid #0E6BA8;
            background: white;
            color: #0E6BA8;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-back:hover {
            background: #0E6BA8;
            color: white;
            transform: translateY(-2px);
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

        .orders-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            border: 2px solid #F0F0F0;
        }

        .orders-card-header {
            background: linear-gradient(135deg, #0E6BA8 0%, #0a4a7d 100%);
            color: white;
            padding: 20px 24px;
            font-size: 16px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .orders-card-header i {
            font-size: 20px;
            opacity: 0.9;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .orders-table {
            width: 100%;
            border-collapse: collapse;
        }

        .orders-table thead {
            background: #F8F9FA;
            border-bottom: 2px solid #E8E8E8;
        }

        .orders-table th {
            padding: 16px 20px;
            text-align: center;
            font-size: 13px;
            font-weight: 700;
            color: #333;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .orders-table tbody tr {
            border-bottom: 1px solid #E8E8E8;
            transition: all 0.2s ease;
        }

        .orders-table tbody tr:hover {
            background: #f9f9f9;
        }

        .orders-table td {
            padding: 16px 20px;
            font-size: 14px;
            color: #333;
            text-align: center;
        }

        .order-code {
            font-weight: 700;
            color: #0E6BA8;
        }

        .guest-name {
            font-weight: 500;
            color: #333;
        }

        .items-count {
            background: #E3F2FD;
            color: #0E6BA8;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            display: inline-block;
        }

        .amount {
            font-weight: 700;
            color: #27AE60;
            font-size: 15px;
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
            padding: 20px 24px;
            border-top: 2px solid #F0F0F0;
        }

        @media (max-width: 768px) {
            .archived-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .filter-group {
                flex-direction: column;
            }

            .filter-group .form-group {
                width: 100%;
            }

            .orders-table th,
            .orders-table td {
                padding: 12px 10px;
                font-size: 13px;
            }
        }
    </style>

    <div class="archived-header">
        <h1>
            <i class="fas fa-archive"></i>
            Archived Dining Orders
        </h1>
        <a href="{{ route('settings.index') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>

    <!-- Filters -->
    <div class="filter-card">
        <div class="filter-title">
            <i class="fas fa-filter"></i>
            Filter Archives
        </div>
        <form method="GET" action="{{ route('settings.archived-dining-orders.index') }}">
            <div class="filter-group">
                <div class="form-group">
                    <label for="guest_name">Guest Name</label>
                    <input type="text" id="guest_name" name="guest_name" placeholder="Search guest name..." value="{{ request('guest_name') }}">
                </div>
                <div class="form-group">
                    <label for="order_code">Order Code</label>
                    <input type="text" id="order_code" name="order_code" placeholder="Search order code..." value="{{ request('order_code') }}">
                </div>
                <div class="filter-buttons">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Filter
                    </button>
                    <a href="{{ route('settings.archived-dining-orders.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Clear
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Orders Table -->
    <div class="orders-card">
        <div class="orders-card-header">
            <i class="fas fa-box"></i>
            Archived Orders
        </div>
        <div class="table-wrapper">
            <table class="orders-table">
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
                    @forelse($archivedOrders as $order)
                        <tr>
                            <td><span class="order-code">#{{ $order->order_code }}</span></td>
                            <td class="guest-name">
                                @if($order->guest_first_name && $order->guest_last_name)
                                    {{ $order->guest_first_name }} {{ $order->guest_last_name }}
                                @else
                                    Walk-in Guest
                                @endif
                            </td>
                            <td>
                                <span class="items-count">
                                    <i class="fas fa-box"></i> {{ count($order->items_json) }} items
                                </span>
                            </td>
                            <td><span class="amount">₱{{ number_format($order->total_amount, 2) }}</span></td>
                            <td>{{ $order->archived_at->format('M d, Y h:i A') }}</td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('settings.archived-dining-orders.show', $order) }}" class="btn-action view" title="View Order">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <form action="{{ route('settings.archived-dining-orders.destroy', $order) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure? This cannot be undone.');">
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
            {{ $archivedOrders->links() }}
        </div>
    </div>
@endsection
