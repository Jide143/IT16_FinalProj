@extends('layout')

@section('title', 'Financial Dashboard')
@section('page-title', 'Financial Dashboard')

@section('content')
    <style>
        .financial-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            gap: 20px;
        }

        .financial-header h1 {
            font-size: 28px;
            font-weight: 700;
            color: #1a1a1a;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .financial-header i {
            color: #0E6BA8;
            font-size: 28px;
        }
    </style>

    <div class="financial-header">
        <h1>
            <i class="fas fa-chart-pie"></i>
            Financial Dashboard
        </h1>
    </div>

    <div class="summary-cards">
        <div class="summary-card">
            <div class="summary-card-label">Today's Income</div>
            <div class="summary-card-value">₱{{ number_format($dailyIncome, 2) }}</div>
            <i class="fas fa-money-bill summary-card-icon"></i>
        </div>

        <div class="summary-card red">
            <div class="summary-card-label">Today's Expenses</div>
            <div class="summary-card-value">₱{{ number_format($dailyExpense, 2) }}</div>
            <i class="fas fa-minus-circle summary-card-icon" style="color: #E74C3C;"></i>
        </div>

        <div class="summary-card green">
            <div class="summary-card-label">Weekly Income</div>
            <div class="summary-card-value">₱{{ number_format($weeklyIncome, 2) }}</div>
            <i class="fas fa-chart-line summary-card-icon" style="color: var(--aqua-green);"></i>
        </div>

        <div class="summary-card green">
            <div class="summary-card-label">Monthly Income</div>
            <div class="summary-card-value">₱{{ number_format($monthlyIncome, 2) }}</div>
            <i class="fas fa-calendar summary-card-icon" style="color: var(--aqua-green);"></i>
        </div>
    </div>

    <!-- Quick Navigation -->
    <div class="card" style="margin-top: 30px;">
        <div class="card-header">Financial Reports</div>
        <div class="card-body">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px;">
                <a href="{{ route('financial.daily') }}" class="btn btn-primary">
                    <i class="fas fa-calendar-day"></i> Daily Report
                </a>
                <a href="{{ route('financial.weekly') }}" class="btn btn-primary">
                    <i class="fas fa-calendar-week"></i> Weekly Report
                </a>
                <a href="{{ route('financial.monthly') }}" class="btn btn-primary">
                    <i class="fas fa-calendar-alt"></i> Monthly Report
                </a>
                <a href="{{ route('financial.yearly') }}" class="btn btn-primary">
                    <i class="fas fa-chart-bar"></i> Yearly Report
                </a>
                <a href="{{ route('financial.category') }}" class="btn btn-primary">
                    <i class="fas fa-layer-group"></i> By Category
                </a>
            </div>
        </div>
    </div>
@endsection
