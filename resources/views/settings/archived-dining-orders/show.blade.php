@extends('layout')

@section('title', 'Archived Dining Order Details')
@section('page-title', 'Archived Dining Order Details')

@section('content')
    <style>
        .detail-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            gap: 20px;
        }

        .detail-header h1 {
            font-size: 28px;
            font-weight: 700;
            color: #1a1a1a;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .detail-header i {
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

        .detail-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            border: 2px solid #F0F0F0;
            overflow: hidden;
            margin-bottom: 24px;
        }

        .detail-card-header {
            background: linear-gradient(135deg, #0E6BA8 0%, #0a4a7d 100%);
            color: white;
            padding: 20px 24px;
            font-size: 16px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .detail-card-header i {
            font-size: 20px;
            opacity: 0.9;
        }

        .detail-card-body {
            padding: 24px;
        }

        .detail-item {
            margin-bottom: 16px;
        }

        .detail-item:last-child {
            margin-bottom: 0;
        }

        .detail-label {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            color: #666;
            margin-bottom: 6px;
            letter-spacing: 0.5px;
        }

        .detail-value {
            font-size: 16px;
            font-weight: 500;
            color: #1a1a1a;
        }

        .detail-value.amount {
            color: #2E7D32;
            font-weight: 700;
            font-size: 18px;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        .items-table thead {
            background: #F8F9FA;
            border-bottom: 2px solid #E8E8E8;
        }

        .items-table th {
            padding: 12px 16px;
            text-align: center;
            font-size: 12px;
            font-weight: 700;
            color: #333;
            text-transform: uppercase;
        }

        .items-table td {
            padding: 12px 16px;
            border-bottom: 1px solid #E8E8E8;
            font-size: 14px;
            text-align: center;
        }

        .item-subtotal {
            font-weight: 700;
            color: #27AE60;
        }

        @media (max-width: 768px) {
            .detail-header {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>

    <div class="detail-header">
        <h1>
            <i class="fas fa-receipt"></i>
            Dining Order Details
        </h1>
        <a href="{{ route('settings.archived-dining-orders.index') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>

    <!-- Order Information -->
    <div class="detail-card">
        <div class="detail-card-header">
            <i class="fas fa-info-circle"></i>
            Order Information
        </div>
        <div class="detail-card-body">
            <div class="detail-item">
                <div class="detail-label">Order Code</div>
                <div class="detail-value">{{ $archivedOrder->order_code }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Guest Name</div>
                <div class="detail-value">
                    @if($archivedOrder->guest_first_name && $archivedOrder->guest_last_name)
                        {{ $archivedOrder->guest_first_name }} {{ $archivedOrder->guest_last_name }}
                    @else
                        Walk-in Guest
                    @endif
                </div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Archived On</div>
                <div class="detail-value">{{ $archivedOrder->archived_at->format('M d, Y - h:i A') }}</div>
            </div>
        </div>
    </div>

    <!-- Items Ordered -->
    <div class="detail-card">
        <div class="detail-card-header">
            <i class="fas fa-box"></i>
            Items Ordered
        </div>
        <div class="detail-card-body">
            <table class="items-table">
                <thead>
                    <tr>
                        <th>Item Name</th>
                        <th style="text-align: center;">Quantity</th>
                        <th style="text-align: right;">Unit Price</th>
                        <th style="text-align: right;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $items = is_array($archivedOrder->items_json) ? $archivedOrder->items_json : (is_string($archivedOrder->items_json) ? json_decode($archivedOrder->items_json, true) : []);
                    @endphp
                    @forelse($items as $item)
                        <tr>
                            <td>{{ $item['name'] ?? 'N/A' }}</td>
                            <td style="text-align: center;">{{ $item['quantity'] ?? 0 }}</td>
                            <td style="text-align: right;">₱{{ number_format($item['price'] ?? 0, 2) }}</td>
                            <td style="text-align: right;" class="item-subtotal">₱{{ number_format(($item['price'] ?? 0) * ($item['quantity'] ?? 0), 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 20px;">No items found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Total Amount -->
    <div class="detail-card">
        <div class="detail-card-header">
            <i class="fas fa-money-bill-wave"></i>
            Total Amount
        </div>
        <div class="detail-card-body">
            <div class="detail-item">
                <div class="detail-label">Total Amount</div>
                <div class="detail-value amount">₱{{ number_format($archivedOrder->total_amount, 2) }}</div>
            </div>
        </div>
    </div>

    <!-- Notes -->
    @if($archivedOrder->notes)
        <div class="detail-card">
            <div class="detail-card-header">
                <i class="fas fa-sticky-note"></i>
                Notes
            </div>
            <div class="detail-card-body">
                <div class="detail-value" style="line-height: 1.6;">{{ $archivedOrder->notes }}</div>
            </div>
        </div>
    @endif
@endsection
