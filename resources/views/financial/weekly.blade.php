@extends('layout')

@section('title', 'Weekly Financial Report')
@section('page-title', 'Weekly Report - {{ $startDate->format("M d") }} to {{ $endDate->format("M d, Y") }}')

@section('content')
    <style>
        @media print {
            .no-print {
                display: none !important;
            }

            body {
                background: white !important;
                color: #000 !important;
            }

            .layout-sidebar {
                display: none !important;
            }

            .layout-main {
                margin-left: 0 !important;
            }

            .print-report {
                max-width: 100% !important;
                margin: 0 !important;
                padding: 25px !important;
                box-shadow: none !important;
                border: none !important;
                page-break-after: always;
            }

            .print-report:last-child {
                page-break-after: avoid;
            }

            .report-header {
                border-bottom: 3px solid #0E6BA8 !important;
                padding-bottom: 15px !important;
                margin-bottom: 20px !important;
            }

            .summary-cards {
                break-inside: avoid;
                page-break-inside: avoid;
            }

            table {
                break-inside: avoid;
                page-break-inside: avoid;
                font-size: 10px !important;
            }

            thead {
                background-color: #F0F0F0 !important;
                display: table-header-group !important;
            }

            tr {
                page-break-inside: avoid !important;
            }

            .financial-records-section {
                page-break-inside: avoid !important;
            }
        }

        .print-report {
            background: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #E0E0E0;
        }

        .report-header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 3px solid #0E6BA8;
            padding-bottom: 15px;
            background: linear-gradient(to bottom, rgba(14, 107, 168, 0.02), transparent);
        }

        .company-name {
            font-size: 18px;
            font-weight: 800;
            color: #0E6BA8;
            margin-bottom: 5px;
            letter-spacing: 0.5px;
        }

        .company-detail {
            font-size: 11px;
            color: #777;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .report-title {
            font-size: 15px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 5px;
        }

        .report-date {
            font-size: 12px;
            color: #666;
            font-weight: 500;
        }

        .print-report .summary-cards {
            display: grid !important;
            grid-template-columns: repeat(3, 1fr) !important;
            gap: 12px !important;
            margin-bottom: 20px !important;
            width: 100%;
        }

        .print-report .summary-card {
            min-width: 0;
            flex: 1;
            padding: 12px !important;
            border-radius: 6px;
            border-left: 4px solid #0E6BA8;
            background: linear-gradient(135deg, #F8FAFB 0%, #F0F5F9 100%);
        }

        .print-report .summary-card.red {
            border-left-color: #E74C3C;
            background: linear-gradient(135deg, #FEF7F6 0%, #FCF0EE 100%);
        }

        .print-report .summary-card.green {
            border-left-color: #27AE60;
            background: linear-gradient(135deg, #F0FEF5 0%, #EAF8F1 100%);
        }

        .print-report .summary-card-label {
            font-size: 10px !important;
            margin-bottom: 6px !important;
            color: #666;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .print-report .summary-card-value {
            font-size: 18px !important;
            font-weight: 700;
            color: #0E6BA8;
        }

        .print-report .summary-card.red .summary-card-value {
            color: #E74C3C;
        }

        .print-report .summary-card.green .summary-card-value {
            color: #27AE60;
        }

        .financial-records-section {
            margin-top: 15px;
        }

        .financial-records-title {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            color: #0E6BA8;
            margin-bottom: 10px;
            padding-bottom: 8px;
            border-bottom: 2px solid #0E6BA8;
            letter-spacing: 0.5px;
        }

        .table-container {
            overflow-x: auto;
            border-radius: 6px;
            border: 1px solid #E0E0E0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: linear-gradient(to bottom, #F8FAFB, #F0F5F9);
        }

        th {
            padding: 8px 10px;
            text-align: left;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            color: #333;
            border-bottom: 2px solid #D0D7DE;
            letter-spacing: 0.3px;
        }

        tbody tr {
            border-bottom: 1px solid #E8E8E8;
            transition: background-color 0.2s;
        }

        tbody tr:hover {
            background-color: #F8FAFB;
        }

        tbody tr:nth-child(even) {
            background-color: #FAFBFC;
        }

        td {
            padding: 8px 10px;
            font-size: 11px;
        }

        .badge {
            display: inline-block;
            font-size: 9px;
            padding: 3px 7px;
            border-radius: 4px;
            font-weight: 600;
        }

        .badge-success {
            background-color: #E6F5ED;
            color: #27AE60;
        }

        .badge-danger {
            background-color: #FAE6E6;
            color: #E74C3C;
        }

        .amount-column {
            font-weight: 700;
        }

        .footer-info {
            border-top: 1px solid #E0E0E0;
            padding-top: 10px;
            margin-top: 15px;
            text-align: center;
            font-size: 9px;
            color: #999;
        }

        .footer-info > div {
            margin-bottom: 2px;
        }

        @media print {
            .print-report .summary-cards {
                display: grid !important;
                grid-template-columns: repeat(3, 1fr) !important;
                gap: 15px !important;
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }

            .table-container {
                border: none !important;
            }

            table {
                font-size: 10px !important;
            }

            th, td {
                padding: 6px 8px !important;
            }

            /* Print pagination - 15 rows per page */
            tbody tr:nth-child(15n) {
                page-break-after: always;
            }

            tbody tr:nth-child(15n) td {
                padding-bottom: 20px !important;
            }

            /* Repeat header on each page */
            thead {
                display: table-header-group !important;
            }

            /* Ensure page breaks don't split rows */
            tbody tr {
                page-break-inside: avoid !important;
            }

            /* Add page separator */
            tbody tr:nth-child(15n)::after {
                content: '';
                display: block;
                page-break-after: always;
            }
        }

        /* Screen-only styles */
        @media screen {
            .print-report {
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            }

            .summary-card {
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            }
        }

        .no-records {
            margin-top: 15px;
            padding: 20px;
            text-align: center;
            color: #999;
            background: #F9F9F9;
            border-radius: 6px;
            font-size: 12px;
        }

        /* Screen pagination - hide rows beyond 15 */
        @media screen {
            tbody tr:nth-child(n+16) {
                display: none;
            }
        }
    </style>

    @php
        $recordsPerPage = 15;
        $currentPage = request('page', 1);
        $totalRecords = $records->count();
        $totalPages = ceil($totalRecords / $recordsPerPage);
        
        if ($currentPage < 1) $currentPage = 1;
        if ($currentPage > $totalPages) $currentPage = $totalPages;
        
        $start = ($currentPage - 1) * $recordsPerPage;
        $paginatedRecords = $records->slice($start, $recordsPerPage)->values();
    @endphp

    <div style="display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: wrap; align-items: center; justify-content: space-between;" class="no-print">
        <div style="display: flex; gap: 10px;">
            <a href="{{ route('financial.dashboard') }}" class="btn btn-secondary" style="border-radius: 6px; padding: 10px 16px; font-size: 14px;">
                <i class="fas fa-arrow-left"></i> Back
            </a>
            <button onclick="window.print();" class="btn btn-primary" style="border-radius: 6px; padding: 10px 16px; font-size: 14px;">
                <i class="fas fa-print"></i> Print Report
            </button>
        </div>
        <div style="color: #666; font-size: 12px; font-weight: 500;">
            Page {{ $currentPage }} of {{ $totalPages }}
        </div>
    </div>

    <!-- Screen View - Paginated Report -->
    <div class="print-report">
        <div class="report-header">
            <div class="company-name">🏖️ KOSTAL BEACH RESORT</div>
            <div class="company-detail">Financial Management System</div>
            <div class="report-title">Weekly Financial Report</div>
            <div class="report-date">{{ $startDate->format('F d, Y') }} — {{ $endDate->format('F d, Y') }}</div>
        </div>

        <div class="summary-cards">
            <div class="summary-card">
                <div class="summary-card-label">Total Income</div>
                <div class="summary-card-value">₱{{ number_format($income, 2) }}</div>
            </div>

            <div class="summary-card red">
                <div class="summary-card-label">Total Expenses</div>
                <div class="summary-card-value">₱{{ number_format($expense, 2) }}</div>
            </div>

            <div class="summary-card green">
                <div class="summary-card-label">Net Profit</div>
                <div class="summary-card-value">₱{{ number_format($profit, 2) }}</div>
            </div>
        </div>

        @if($totalRecords > 0)
            <div class="financial-records-section">
                <h3 class="financial-records-title">Financial Records</h3>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Type</th>
                                <th>Category</th>
                                <th>Amount</th>
                                <th>Description</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($records as $record)
                                <tr>
                                    <td>{{ $record->record_date->format('M d, Y') }}</td>
                                    <td>
                                        <span class="badge badge-{{ $record->type === 'income' ? 'success' : 'danger' }}">
                                            {{ ucfirst($record->type) }}
                                        </span>
                                    </td>
                                    <td>{{ ucfirst(str_replace('_', ' ', $record->category)) }}</td>
                                    <td class="amount-column" style="color: {{ $record->type === 'income' ? '#27AE60' : '#E74C3C' }};">₱{{ number_format($record->amount, 2) }}</td>
                                    <td>{{ $record->description ?: '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="no-records">
                <i class="fas fa-inbox"></i> No financial records this week
            </div>
        @endif

        <div class="footer-info">
            <div>Generated on {{ \Carbon\Carbon::now()->format('F d, Y \a\t g:i A') }}</div>
            <div>Kostal Beach Resort Management System</div>
        </div>

        @if($totalPages > 1)
        <div style="display: flex; gap: 10px; justify-content: center; align-items: center; margin-top: 25px; padding-top: 20px; border-top: 1px solid #E0E0E0;" class="no-print">
            @if($currentPage > 1)
                <a href="{{ request()->fullUrlWithQuery(['page' => $currentPage - 1]) }}" class="btn btn-secondary" style="border-radius: 6px; padding: 10px 16px; font-size: 14px;">
                    <i class="fas fa-chevron-left"></i> Previous
                </a>
            @else
                <button disabled class="btn btn-secondary" style="border-radius: 6px; padding: 10px 16px; font-size: 14px; opacity: 0.5; cursor: not-allowed;">
                    <i class="fas fa-chevron-left"></i> Previous
                </button>
            @endif

            <span style="color: #666; font-size: 14px; font-weight: 500; min-width: 100px; text-align: center;">
                Page {{ $currentPage }} of {{ $totalPages }}
            </span>

            @if($currentPage < $totalPages)
                <a href="{{ request()->fullUrlWithQuery(['page' => $currentPage + 1]) }}" class="btn btn-primary" style="border-radius: 6px; padding: 10px 16px; font-size: 14px;">
                    Next <i class="fas fa-chevron-right"></i>
                </a>
            @else
                <button disabled class="btn btn-primary" style="border-radius: 6px; padding: 10px 16px; font-size: 14px; opacity: 0.5; cursor: not-allowed;">
                    Next <i class="fas fa-chevron-right"></i>
                </button>
            @endif
        </div>
        @endif
    </div>
@endsection
