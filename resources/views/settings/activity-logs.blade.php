@extends('layout')

@section('title', 'Activity Logs')
@section('page-title', 'Staff Activity Logs')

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

        .logs-card {
            background: white;
            border-radius: 12px;
            padding: 0;
            border: 2px solid #F0F0F0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .logs-card-header {
            background: linear-gradient(135deg, #0E6BA8 0%, #0a4a7d 100%);
            color: white;
            padding: 20px 24px;
            font-size: 16px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logs-card-header i {
            font-size: 20px;
            opacity: 0.9;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .logs-table {
            width: 100%;
            border-collapse: collapse;
        }

        .logs-table thead {
            background: #F8F9FA;
            border-bottom: 2px solid #E8E8E8;
        }

        .logs-table th {
            padding: 16px 20px;
            text-align: center;
            font-size: 13px;
            font-weight: 700;
            color: #333;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .logs-table tbody tr {
            border-bottom: 1px solid #E8E8E8;
            transition: all 0.2s ease;
        }

        .logs-table tbody tr:hover {
            background: #f9f9f9;
        }

        .logs-table td {
            padding: 16px 20px;
            font-size: 14px;
            color: #333;
            text-align: center;
        }

        .timestamp {
            font-family: 'Courier New', monospace;
            font-size: 13px;
            font-weight: 500;
            color: #666;
        }

        .user-name {
            font-weight: 500;
            color: #333;
        }

        .action-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .action-badge.check_in {
            background: #C8E6C9;
            color: #2E7D32;
        }

        .action-badge.check_out {
            background: #FFE0B2;
            color: #E65100;
        }

        .action-badge.create {
            background: #E3F2FD;
            color: #0E6BA8;
        }

        .action-badge.update {
            background: #F3E5F5;
            color: #6A1B9A;
        }

        .action-badge.delete {
            background: #FFEBEE;
            color: #C62828;
        }

        .action-badge.login {
            background: #E0F2F1;
            color: #00695C;
        }

        .action-badge.logout {
            background: #FFF8E1;
            color: #F57F17;
        }

        .module-name {
            font-weight: 600;
            color: #0E6BA8;
        }

        .description {
            color: #555;
            max-width: 400px;
        }

        .ip-address {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            color: #999;
            background: #F5F5F5;
            padding: 4px 8px;
            border-radius: 4px;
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

        .logs-card-body {
            padding: 24px;
        }

        .pagination-wrapper {
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid #F0F0F0;
            display: flex;
            justify-content: center;
            gap: 16px;
            flex-wrap: wrap;
            align-items: center;
        }

        .pagination-wrapper .pagination {
            display: flex !important;
            gap: 16px !important;
            margin: 0 !important;
            list-style: none !important;
            padding: 0 !important;
        }

        .pagination-wrapper .pagination li {
            display: inline-block !important;
            margin: 0 !important;
        }

        .pagination-wrapper .pagination li a,
        .pagination-wrapper .pagination li span,
        .pagination-wrapper .pagination .page-link {
            display: inline-block !important;
            padding: 14px 28px !important;
            border: 2px solid #D8D8D8 !important;
            border-radius: 8px !important;
            font-size: 15px !important;
            font-weight: 600 !important;
            color: var(--dark-gray) !important;
            background: white !important;
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1) !important;
            cursor: pointer !important;
            text-decoration: none !important;
            white-space: nowrap !important;
        }

        .pagination-wrapper .pagination li a:hover,
        .pagination-wrapper .pagination li span:hover,
        .pagination-wrapper .pagination .page-link:hover {
            background: var(--ocean-blue) !important;
            color: white !important;
            border-color: var(--ocean-blue) !important;
            transform: translateY(-3px) !important;
            box-shadow: 0 4px 12px rgba(14, 107, 168, 0.25) !important;
        }

        .pagination-wrapper .pagination .page-item.active .page-link,
        .pagination-wrapper .pagination li.active span {
            background: var(--ocean-blue) !important;
            color: white !important;
            border-color: var(--ocean-blue) !important;
        }

        .pagination-wrapper .pagination .page-item.disabled .page-link,
        .pagination-wrapper .pagination li.disabled span {
            color: #CCC !important;
            background: #F9F9F9 !important;
            border-color: #E8E8E8 !important;
            cursor: not-allowed !important;
            opacity: 0.6 !important;
        }

        @media (max-width: 768px) {
            .activity-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .logs-table th,
            .logs-table td {
                padding: 12px 10px;
                font-size: 13px;
            }

            .description {
                max-width: 200px;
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
        <a href="{{ route('settings.archives.index') }}" class="btn btn-primary settings-nav-link" data-section="archives">
            <i class="fas fa-archive"></i> Archives
        </a>
        <a href="{{ route('settings.activity-logs') }}" class="btn btn-primary settings-nav-link active" data-section="activity-logs">
            <i class="fas fa-history"></i> Activity Logs
        </a>
    </div>

    <div class="logs-card">
        <div class="logs-card-header">
            <i class="fas fa-history"></i>
            Staff Activity Logs
        </div>
        <div class="logs-card-body">
            <div class="table-wrapper">
                <table class="logs-table">
                    <thead>
                        <tr>
                            <th>Timestamp</th>
                            <th>User</th>
                            <th>Action</th>
                            <th>Module</th>
                            <th>Description</th>
                            <th>IP Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            <tr>
                                <td><span class="timestamp">{{ $log->created_at->format('M d, Y h:i:s A') }}</span></td>
                                <td><span class="user-name">{{ $log->user->name }}</span></td>
                                <td>
                                    <span class="action-badge {{ strtolower(str_replace(' ', '_', $log->action)) }}">
                                        {{ ucfirst($log->action) }}
                                    </span>
                                </td>
                                <td><span class="module-name">{{ ucfirst($log->module) }}</span></td>
                                <td><span class="description">{{ $log->description }}</span></td>
                                <td><span class="ip-address">{{ $log->ip_address }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="empty-state">
                                        <i class="fas fa-inbox"></i>
                                        <p>No activity logs found</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($logs->hasPages())
                <div class="pagination-wrapper">
                    {{ $logs->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
