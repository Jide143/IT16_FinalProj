<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daily Financial Report - {{ \Carbon\Carbon::now()->format('M d, Y') }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background: white;
            padding: 20px;
        }

        .print-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
        }

        /* Header Section */
        .report-header {
            text-align: center;
            margin-bottom: 40px;
            border-bottom: 3px solid #0E6BA8;
            padding-bottom: 20px;
        }

        .company-info {
            margin-bottom: 15px;
        }

        .company-name {
            font-size: 24px;
            font-weight: 700;
            color: #0E6BA8;
            margin-bottom: 5px;
        }

        .company-detail {
            font-size: 13px;
            color: #666;
        }

        .report-title {
            font-size: 20px;
            font-weight: 700;
            color: #1a1a1a;
            margin: 15px 0 5px 0;
        }

        .report-date {
            font-size: 14px;
            color: #666;
        }

        /* Summary Section */
        .summary-section {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 40px;
        }

        .summary-box {
            border: 2px solid #E0E0E0;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
        }

        .summary-box.income {
            border-left: 5px solid #27AE60;
            background: #f0fdf4;
        }

        .summary-box.expense {
            border-left: 5px solid #E74C3C;
            background: #fef2f2;
        }

        .summary-box.profit {
            border-left: 5px solid #0E6BA8;
            background: #f0f7ff;
        }

        .summary-label {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            color: #666;
            margin-bottom: 8px;
            letter-spacing: 0.5px;
        }

        .summary-value {
            font-size: 24px;
            font-weight: 700;
            color: #1a1a1a;
        }

        .summary-box.income .summary-value {
            color: #27AE60;
        }

        .summary-box.expense .summary-value {
            color: #E74C3C;
        }

        .summary-box.profit .summary-value {
            color: #0E6BA8;
        }

        /* Table Section */
        .records-section {
            margin-bottom: 40px;
        }

        .section-title {
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            color: #0E6BA8;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 2px solid #0E6BA8;
            letter-spacing: 0.5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #F5F5F5;
        }

        th {
            padding: 12px;
            text-align: left;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            color: #333;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #E0E0E0;
        }

        td {
            padding: 11px 12px;
            font-size: 13px;
            border-bottom: 1px solid #E8E8E8;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        /* Type Badge */
        .type-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .type-badge.income {
            background: #E8F5E9;
            color: #27AE60;
        }

        .type-badge.expense {
            background: #FFEBEE;
            color: #E74C3C;
        }

        .amount {
            font-weight: 700;
            text-align: right;
            min-width: 90px;
        }

        .amount.income {
            color: #27AE60;
        }

        .amount.expense {
            color: #E74C3C;
        }

        .empty-state {
            padding: 30px;
            text-align: center;
            color: #999;
            font-style: italic;
        }

        /* Footer Section */
        .report-footer {
            border-top: 2px solid #E0E0E0;
            padding-top: 15px;
            margin-top: 30px;
            text-align: center;
            font-size: 12px;
            color: #999;
        }

        .footer-line {
            margin-bottom: 8px;
        }

        /* Print Styles */
        @media print {
            body {
                padding: 0;
                background: white;
            }

            .print-container {
                max-width: 100%;
            }

            .no-print {
                display: none !important;
            }

            @page {
                margin: 15mm;
            }
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 10px 16px;
            border: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
        }

        .btn-primary {
            background: #0E6BA8;
            color: white;
        }

        .btn-primary:hover {
            background: #0a4a7d;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(14, 107, 168, 0.3);
        }

        .btn-secondary {
            background: #f0f0f0;
            color: #333;
            border: 1px solid #ddd;
        }

        .btn-secondary:hover {
            background: #e8e8e8;
        }
    </style>
</head>
<body>
    <div class="action-buttons no-print" style="margin-bottom: 20px;">
        <a href="{{ route('financial.dashboard') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back
        </a>
        <button onclick="window.print()" class="btn btn-primary">
            <i class="fas fa-print"></i> Print Report
        </button>
    </div>

    <div class="print-container">
        <!-- Header -->
        <div class="report-header">
            <div class="company-info">
                <div class="company-name">🏖️ KOSTAL BEACH RESORT</div>
                <div class="company-detail">Financial Management System</div>
            </div>
            <div class="report-title">Daily Financial Report</div>
            <div class="report-date">{{ \Carbon\Carbon::now()->format('l, F d, Y') }}</div>
        </div>

        <!-- Summary Cards -->
        <div class="summary-section">
            <div class="summary-box income">
                <div class="summary-label">Total Income</div>
                <div class="summary-value">₱{{ number_format($income, 2) }}</div>
            </div>
            <div class="summary-box expense">
                <div class="summary-label">Total Expenses</div>
                <div class="summary-value">₱{{ number_format($expense, 2) }}</div>
            </div>
            <div class="summary-box profit">
                <div class="summary-label">Net Profit</div>
                <div class="summary-value">₱{{ number_format($profit, 2) }}</div>
            </div>
        </div>

        <!-- Records Table -->
        @if($records->count() > 0)
            <div class="records-section">
                <div class="section-title">Financial Records</div>
                <table>
                    <thead>
                        <tr>
                            <th style="width: 12%;">Type</th>
                            <th style="width: 22%;">Category</th>
                            <th style="width: 16%;">Amount</th>
                            <th style="width: 35%;">Description</th>
                            <th style="width: 15%;">Reference</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($records as $record)
                            <tr>
                                <td>
                                    <span class="type-badge {{ $record->type }}">
                                        {{ ucfirst($record->type) }}
                                    </span>
                                </td>
                                <td>{{ ucfirst(str_replace('_', ' ', $record->category)) }}</td>
                                <td class="amount {{ $record->type }}">
                                    ₱{{ number_format($record->amount, 2) }}
                                </td>
                                <td>
                                    @if($record->description)
                                        {{ $record->description }}
                                    @else
                                        <span style="color: #ccc;">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if($record->reservation)
                                        <span style="font-family: monospace; font-size: 12px; font-weight: 600;">{{ $record->reservation->reservation_code }}</span>
                                    @elseif($record->dining_order)
                                        <span style="font-family: monospace; font-size: 12px; font-weight: 600;">{{ $record->dining_order->order_code }}</span>
                                    @else
                                        <span style="color: #ccc;">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="records-section">
                <div class="section-title">Financial Records</div>
                <div class="empty-state">
                    No financial records for today
                </div>
            </div>
        @endif

        <!-- Footer -->
        <div class="report-footer">
            <div class="footer-line">Generated on {{ \Carbon\Carbon::now()->format('F d, Y \a\t g:i A') }}</div>
            <div class="footer-line">Kostal Beach Resort Management System</div>
        </div>
    </div>
</body>
</html>
