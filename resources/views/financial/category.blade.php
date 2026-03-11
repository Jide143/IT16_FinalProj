@extends('layout')

@section('title', 'Income by Category Report')
@section('page-title', 'Income by Category')

@section('content')
    <div style="display: flex; gap: 10px; margin-bottom: 20px;">
        <a href="{{ route('financial.dashboard') }}" class="btn btn-secondary">Back</a>
        <button onclick="window.print()" class="btn btn-primary">
            <i class="fas fa-print"></i> Print
        </button>
    </div>

    <!-- Income by Category -->
    <div class="card">
        <div class="card-header">Income Breakdown by Category</div>
        <div class="card-body">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Category</th>
                            <th>Transaction Count</th>
                            <th>Total Amount</th>
                            <th>Average per Transaction</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($incomeByCategory as $record)
                            <tr>
                                <td><strong>{{ ucfirst(str_replace('_', ' ', $record->category)) }}</strong></td>
                                <td>{{ $record->count }}</td>
                                <td>₱{{ number_format($record->total, 2) }}</td>
                                <td>₱{{ number_format($record->total / $record->count, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">No income records found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Expenses by Category -->
    <div class="card" style="margin-top: 30px;">
        <div class="card-header">Expense Breakdown by Category</div>
        <div class="card-body">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Category</th>
                            <th>Transaction Count</th>
                            <th>Total Amount</th>
                            <th>Average per Transaction</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($expenseByCategory as $record)
                            <tr>
                                <td><strong>{{ ucfirst(str_replace('_', ' ', $record->category)) }}</strong></td>
                                <td>{{ $record->count }}</td>
                                <td>₱{{ number_format($record->total, 2) }}</td>
                                <td>₱{{ number_format($record->total / $record->count, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">No expense records found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
