@extends('layout')

@section('title', 'Dining Order Details')
@section('page-title', 'Order Details')

@section('content')
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .receipt-wrapper {
            max-width: 1100px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Main Receipt Card */
        .receipt-main {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        }

        /* Receipt Header */
        .receipt-header-section {
            background: linear-gradient(135deg, #f8fbff 0%, #f0fef9 100%);
            border-bottom: 3px solid var(--ocean-blue);
            padding: 40px 30px;
            text-align: center;
        }

        .receipt-logo-container {
            margin-bottom: 20px;
        }

        .receipt-logo {
            max-width: 160px;
            max-height: 160px;
            height: auto;
            width: auto;
            object-fit: contain;
            filter: drop-shadow(0 4px 8px rgba(14, 107, 168, 0.15));
        }

        .receipt-title {
            font-size: 32px;
            font-weight: 800;
            color: var(--ocean-blue);
            margin: 16px 0 8px 0;
            letter-spacing: 1px;
        }

        .receipt-order-code {
            font-size: 14px;
            color: #999;
            font-weight: 600;
            letter-spacing: 0.5px;
            margin-bottom: 16px;
        }

        .receipt-divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--ocean-blue), transparent);
            margin: 20px 0;
            opacity: 0.5;
        }

        .receipt-status {
            display: inline-block;
            padding: 10px 24px;
            border-radius: 25px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            margin-top: 8px;
        }

        .status-delivered {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            color: #155724;
        }

        .status-preparing {
            background: linear-gradient(135deg, #fff3cd 0%, #ffeeba 100%);
            color: #856404;
        }

        .status-pending {
            background: linear-gradient(135deg, #d1ecf1 0%, #bee5eb 100%);
            color: #0c5460;
        }

        .status-cancelled {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            color: #721c24;
        }

        /* Content Section */
        .receipt-content {
            padding: 30px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }

        .info-card {
            padding: 20px;
            background: linear-gradient(135deg, #fafbff 0%, #f5f9ff 100%);
            border-radius: 12px;
            border: 1px solid #e8f0ff;
        }

        .info-card-title {
            font-size: 12px;
            font-weight: 800;
            color: var(--ocean-blue);
            text-transform: uppercase;
            letter-spacing: 0.7px;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 2px solid rgba(14, 107, 168, 0.2);
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            font-size: 13px;
        }

        .info-label {
            color: #666;
            font-weight: 600;
        }

        .info-value {
            color: var(--dark-gray);
            font-weight: 700;
            text-align: right;
        }

        /* Items Table */
        .items-section {
            margin-bottom: 30px;
        }

        .items-title {
            font-size: 14px;
            font-weight: 800;
            color: var(--ocean-blue);
            text-transform: uppercase;
            letter-spacing: 0.7px;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 2px solid rgba(14, 107, 168, 0.2);
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .table-header {
            background: linear-gradient(135deg, var(--ocean-blue) 0%, #0a5a8f 100%);
            color: white;
        }

        .table-header th {
            padding: 14px 12px;
            text-align: left;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table-header th:nth-child(2),
        .table-header th:nth-child(3),
        .table-header th:nth-child(4) {
            text-align: right;
        }

        .table-body td {
            padding: 14px 12px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 13px;
        }

        .table-body tr:hover {
            background: #f9fbff;
        }

        .item-name {
            font-weight: 700;
            color: var(--dark-gray);
        }

        .qty-cell,
        .price-cell,
        .total-cell {
            text-align: right;
            font-weight: 600;
            color: #666;
        }

        .total-cell {
            color: var(--ocean-blue);
            font-weight: 700;
        }

        /* Summary Section */
        .summary-box {
            background: linear-gradient(135deg, #f8fbff 0%, #f0fef9 100%);
            border: 2px solid #e8f0ff;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 30px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            font-size: 13px;
        }

        .summary-label {
            color: #666;
            font-weight: 600;
        }

        .summary-value {
            color: var(--dark-gray);
            font-weight: 700;
        }

        .summary-row.grand-total {
            border-top: 2px solid rgba(14, 107, 168, 0.2);
            padding-top: 14px;
            font-size: 18px;
        }

        .summary-row.grand-total .summary-label,
        .summary-row.grand-total .summary-value {
            color: var(--ocean-blue);
            font-weight: 800;
        }

        /* Notes Section */
        .notes-section {
            background: linear-gradient(135deg, #fffbf0 0%, #fff8f0 100%);
            border-left: 4px solid #f59e0b;
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 30px;
        }

        .notes-label {
            font-size: 12px;
            font-weight: 800;
            color: #b45309;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        .notes-text {
            color: #78350f;
            font-size: 13px;
            line-height: 1.6;
            font-weight: 500;
        }

        /* Control Section */
        .control-section {
            background: white;
            padding: 20px;
            border-top: 1px solid #f0f0f0;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 20px;
        }

        .control-form {
            display: contents;
        }

        .status-control {
            grid-column: 1;
        }

        .status-label {
            font-size: 12px;
            font-weight: 700;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
            display: block;
        }

        .status-select {
            width: 100%;
            padding: 10px 12px;
            border: 1.5px solid #e0e0e0;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            color: var(--dark-gray);
            background: white;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .status-select:hover {
            border-color: var(--ocean-blue);
        }

        .status-select:focus {
            outline: none;
            border-color: var(--ocean-blue);
            box-shadow: 0 0 0 3px rgba(14, 107, 168, 0.1);
        }

        /* Buttons */
        .button-group {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        .btn {
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-print {
            background: linear-gradient(135deg, var(--ocean-blue) 0%, #0a5a8f 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(14, 107, 168, 0.3);
        }

        .btn-print:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(14, 107, 168, 0.4);
        }

        .btn-back {
            background: white;
            color: var(--ocean-blue);
            border: 2px solid var(--ocean-blue);
        }

        .btn-back:hover {
            background: #f0f7ff;
        }

        .btn-delete {
            background: #fee;
            color: #ef4444;
            border: 2px solid #ef4444;
        }

        .btn-delete:hover {
            background: #ef4444;
            color: white;
        }

        .btn-update {
            background: linear-gradient(135deg, var(--aqua-green) 0%, #059669 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
            grid-column: 2;
        }

        .btn-update:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.4);
        }

        /* Print Styles */
        @media print {
            .button-group,
            .control-section,
            .page-title {
                display: none !important;
            }

            .receipt-wrapper {
                max-width: 100%;
                padding: 0;
            }

            .receipt-main {
                box-shadow: none;
                border: 1px solid #ddd;
            }
        }

        @media (max-width: 768px) {
            .info-grid {
                grid-template-columns: 1fr;
            }

            .button-group {
                grid-template-columns: 1fr;
            }

            .control-section {
                grid-template-columns: 1fr;
            }

            .btn-update {
                grid-column: 1;
            }

            .receipt-header-section {
                padding: 30px 20px;
            }

            .receipt-content {
                padding: 20px;
            }

            .receipt-title {
                font-size: 24px;
            }
        }
    </style>

    <div class="receipt-wrapper">
        <div class="receipt-main">
            <!-- Header -->
            <div class="receipt-header-section">
                <div class="receipt-title">Order Receipt</div>
                <div class="receipt-order-code">#{{ $order->order_code }}</div>
                <div class="receipt-divider"></div>
                <span class="receipt-status status-{{ $order->status === 'delivered' ? 'delivered' : ($order->status === 'preparing' ? 'preparing' : ($order->status === 'cancelled' ? 'cancelled' : 'pending')) }}">
                    {{ ucfirst($order->status) }}
                </span>
            </div>

            <!-- Content -->
            <div class="receipt-content">
                <!-- Info Cards -->
                <div class="info-grid">
                    <!-- Order Information -->
                    <div class="info-card">
                        <div class="info-card-title">Order Information</div>
                        <div class="info-row">
                            <span class="info-label">Order Code</span>
                            <span class="info-value">{{ $order->order_code }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Date</span>
                            <span class="info-value">{{ $order->created_at->format('M d, Y') }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Time</span>
                            <span class="info-value">{{ $order->created_at->format('h:i A') }}</span>
                        </div>
                    </div>

                    <!-- Guest Information -->
                    <div class="info-card">
                        <div class="info-card-title">Guest Information</div>
                        @if($order->reservation)
                            <div class="info-row">
                                <span class="info-label">Name</span>
                                <span class="info-value">{{ $order->reservation->guest_first_name }} {{ $order->reservation->guest_last_name }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Room</span>
                                <span class="info-value">{{ $order->reservation->room->room_number }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Type</span>
                                <span class="info-value">Guest Order</span>
                            </div>
                        @else
                            <div class="info-row">
                                <span class="info-label">Type</span>
                                <span class="info-value">Walk-in Order</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Status</span>
                                <span class="info-value">No Reservation</span>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Items -->
                <div class="items-section">
                    <div class="items-title">Order Items</div>
                    <table class="items-table">
                        <thead class="table-header">
                            <tr>
                                <th>Item</th>
                                <th>Qty</th>
                                <th>Price</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody class="table-body">
                            @php
                                $items = json_decode($order->items_json, true);
                            @endphp
                            @foreach($items as $item)
                                <tr>
                                    <td class="item-name">{{ $item['name'] }}</td>
                                    <td class="qty-cell">{{ $item['quantity'] }}</td>
                                    <td class="price-cell">₱{{ number_format($item['price'], 2) }}</td>
                                    <td class="total-cell">₱{{ number_format($item['price'] * $item['quantity'], 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <!-- Summary -->
                    <div class="summary-box">
                        <div class="summary-row">
                            <span class="summary-label">Subtotal</span>
                            <span class="summary-value">₱{{ number_format($order->total_amount, 2) }}</span>
                        </div>
                        <div class="summary-row grand-total">
                            <span class="summary-label">Grand Total</span>
                            <span class="summary-value">₱{{ number_format($order->total_amount, 2) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Notes -->
                @if($order->notes)
                    <div class="notes-section">
                        <div class="notes-label">Special Instructions</div>
                        <div class="notes-text">{{ $order->notes }}</div>
                    </div>
                @endif

                <!-- Status Control -->
                <div class="control-section">
                    <form method="POST" action="{{ route('dining.update-status', $order) }}" class="control-form">
                        @csrf
                        @method('PUT')
                        
                        <div class="status-control">
                            <label class="status-label">Update Status</label>
                            <select name="status" class="status-select">
                                <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="preparing" {{ $order->status === 'preparing' ? 'selected' : '' }}>Preparing</option>
                                <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                                <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-update">
                            <i class="fas fa-check-circle"></i> Update Status
                        </button>
                    </form>
                </div>

                <!-- Action Buttons -->
                <div class="button-group">
                    <button onclick="window.print()" class="btn btn-print">
                        <i class="fas fa-print"></i> Print Receipt
                    </button>
                    <a href="{{ route('dining.index') }}" class="btn btn-back">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
