@extends('layout')

@section('title', 'Archive Details')
@section('page-title', 'Archive Details')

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

        .details-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 24px;
            margin-bottom: 30px;
        }

        .detail-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            border: 2px solid #F0F0F0;
            overflow: hidden;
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

        .summary-card {
            background: linear-gradient(135deg, #f8fbff 0%, #f0f7ff 100%);
            border: 2px solid #E8F1FB;
            border-radius: 12px;
            padding: 24px;
            margin-top: 30px;
        }

        .summary-title {
            font-size: 16px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .summary-item {
            background: white;
            padding: 16px;
            border-radius: 8px;
            border: 1px solid #E0E0E0;
        }

        .summary-item-label {
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            color: #666;
            margin-bottom: 8px;
        }

        .summary-item-value {
            font-size: 18px;
            font-weight: 700;
            color: #0E6BA8;
        }

        .summary-item-value.total {
            color: #2E7D32;
            font-size: 24px;
        }

        @media (max-width: 768px) {
            .detail-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .details-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="detail-header">
        <h1>
            <i class="fas fa-archive"></i>
            Archive Details
        </h1>
        <a href="{{ route('settings.archives.index') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>

    <!-- Guest Information -->
    <div class="details-grid">
        <!-- Guest Information Card -->
        <div class="detail-card">
            <div class="detail-card-header">
                <i class="fas fa-user-circle"></i>
                Guest Information
            </div>
            <div class="detail-card-body">
                <div class="detail-item">
                    <div class="detail-label">Guest Name</div>
                    <div class="detail-value">{{ $archive->guest_first_name }} {{ $archive->guest_last_name }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Contact Number</div>
                    <div class="detail-value">{{ $archive->guest_phone }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Room Number</div>
                    <div class="detail-value">
                        <span class="badge badge-info">{{ $archive->room_number }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stay Information Card -->
        <div class="detail-card">
            <div class="detail-card-header">
                <i class="fas fa-calendar-alt"></i>
                Stay Information
            </div>
            <div class="detail-card-body">
                <div class="detail-item">
                    <div class="detail-label">Check-in Date</div>
                    <div class="detail-value">{{ $archive->check_in_date->format('M d, Y - h:i A') }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Check-out Date</div>
                    <div class="detail-value">{{ $archive->check_out_date->format('M d, Y - h:i A') }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Archived On</div>
                    <div class="detail-value">{{ $archive->archived_at->format('M d, Y - h:i A') }}</div>
                </div>
            </div>
        </div>

        <!-- Charges Card -->
        <div class="detail-card">
            <div class="detail-card-header">
                <i class="fas fa-money-bill-wave"></i>
                Charges Breakdown
            </div>
            <div class="detail-card-body">
                <div class="detail-item">
                    <div class="detail-label">Room Charge</div>
                    <div class="detail-value amount">₱{{ number_format($archive->total_room_charge, 2) }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Dining Orders</div>
                    <div class="detail-value amount">₱{{ number_format($archive->dining_orders_total, 2) }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Transactions</div>
                    <div class="detail-value amount">₱{{ number_format($archive->transactions_total, 2) }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Card -->
    <div class="summary-card">
        <div class="summary-title">
            <i class="fas fa-chart-bar"></i>
            Financial Summary
        </div>
        <div class="summary-grid">
            <div class="summary-item">
                <div class="summary-item-label">Dining Orders</div>
                <div class="summary-item-value">{{ $archive->dining_orders_count }}</div>
            </div>
            <div class="summary-item">
                <div class="summary-item-label">Transactions</div>
                <div class="summary-item-value">{{ $archive->transactions_count }}</div>
            </div>
            <div class="summary-item">
                <div class="summary-item-label">Total Amount</div>
                <div class="summary-item-value total">₱{{ number_format($archive->total_amount, 2) }}</div>
            </div>
        </div>
    </div>

    <!-- Notes Card -->
    @if($archive->notes)
        <div class="detail-card" style="margin-top: 30px;">
            <div class="detail-card-header">
                <i class="fas fa-sticky-note"></i>
                Notes
            </div>
            <div class="detail-card-body">
                <div class="detail-value" style="line-height: 1.6;">{{ $archive->notes }}</div>
            </div>
        </div>
    @endif
@endsection
