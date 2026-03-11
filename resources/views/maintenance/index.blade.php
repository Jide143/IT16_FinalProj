@extends('layout')

@section('title', 'Maintenance Requests')
@section('page-title', 'Maintenance Requests')

@section('content')
    <style>
        .maint-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            gap: 20px;
        }

        .maint-header h1 {
            font-size: 28px;
            font-weight: 700;
            color: #1a1a1a;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .maint-header i {
            color: #0E6BA8;
            font-size: 28px;
        }

        .maint-new-btn {
            padding: 11px 24px;
            background: linear-gradient(135deg, #0E6BA8 0%, #0a4a7d 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            font-size: 14px;
        }

        .maint-new-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(14, 107, 168, 0.3);
        }

        .filter-card {
            background: linear-gradient(135deg, #f8fbff 0%, #f0f7ff 100%);
            border: 2px solid #E8F1FB;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 28px;
            transition: all 0.3s ease;
        }

        .filter-card:hover {
            border-color: #0E6BA8;
            box-shadow: 0 4px 12px rgba(14, 107, 168, 0.08);
        }

        .filter-title {
            font-size: 12px;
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
            font-size: 14px;
        }

        .filter-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            align-items: flex-end;
        }

        .form-group-maint {
            display: flex;
            flex-direction: column;
        }

        .form-group-maint label {
            font-size: 12px;
            font-weight: 700;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        .form-group-maint select {
            padding: 11px 14px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
            background: white;
        }

        .form-group-maint select:focus {
            outline: none;
            border-color: #0E6BA8;
            box-shadow: 0 0 0 3px rgba(14, 107, 168, 0.1);
        }

        .filter-buttons {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }

        .btn-filter {
            padding: 10px 20px;
            border-radius: 8px;
            border: none;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-filter.primary {
            background: linear-gradient(135deg, #0E6BA8 0%, #0a4a7d 100%);
            color: white;
        }

        .btn-filter.primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(14, 107, 168, 0.3);
        }

        .btn-filter.secondary {
            background: white;
            color: #666;
            border: 2px solid #ddd;
        }

        .btn-filter.secondary:hover {
            border-color: #999;
            background: #f9f9f9;
        }

        .table-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            border: 1px solid #F0F0F0;
        }

        .table-card-header {
            background: linear-gradient(135deg, #0E6BA8 0%, #0a4a7d 100%);
            color: white;
            padding: 18px 24px;
            font-size: 15px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .table-card-header i {
            font-size: 18px;
        }

        .maint-table {
            width: 100%;
            border-collapse: collapse;
        }

        .maint-table thead {
            background: #F8F9FA;
            border-bottom: 2px solid #E8E8E8;
        }

        .maint-table th {
            padding: 16px 20px;
            text-align: center;
            font-size: 13px;
            font-weight: 700;
            color: #333;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .maint-table tbody tr {
            border-bottom: 1px solid #E8E8E8;
            transition: all 0.2s ease;
        }

        .maint-table tbody tr:hover {
            background: #f9f9f9;
        }

        .maint-table td {
            padding: 16px 20px;
            font-size: 14px;
            color: #333;
            text-align: center;
        }

        .request-code {
            font-weight: 700;
            color: #0E6BA8;
        }

        .badge-maint {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .badge-low { background: #E8F5E9; color: #2E7D32; }
        .badge-medium { background: #FFF3E0; color: #E65100; }
        .badge-high { background: #FFE0B2; color: #E65100; }
        .badge-urgent { background: #FFEBEE; color: #C62828; }
        .badge-pending { background: #FFF3E0; color: #E65100; }
        .badge-in_progress { background: #E3F2FD; color: #1565C0; }
        .badge-completed { background: #C8E6C9; color: #2E7D32; }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .btn-action-maint {
            padding: 8px 12px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
        }

        .btn-action-maint.view {
            background: #E3F2FD;
            color: #0E6BA8;
        }

        .btn-action-maint.view:hover {
            background: #0E6BA8;
            color: white;
            transform: translateY(-2px);
        }

        .btn-action-maint.edit {
            background: #FFF3E0;
            color: #E65100;
        }

        .btn-action-maint.edit:hover {
            background: #E65100;
            color: white;
            transform: translateY(-2px);
        }

        .btn-action-maint.archive {
            background: #F3E5F5;
            color: #7B1FA2;
        }

        .btn-action-maint.archive:hover {
            background: #7B1FA2;
            color: white;
            transform: translateY(-2px);
        }

        .empty-state {
            padding: 60px 20px;
            text-align: center;
            color: #999;
        }

        .empty-state i {
            font-size: 48px;
            color: #DDD;
            margin-bottom: 16px;
        }

        .empty-state p {
            font-size: 16px;
            margin: 0;
        }

        .pagination-section {
            padding: 20px 24px;
            border-top: 1px solid #F0F0F0;
        }

        @media (max-width: 768px) {
            .maint-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .filter-row {
                grid-template-columns: 1fr;
            }

            .filter-buttons {
                flex-direction: column;
                width: 100%;
            }

            .btn-filter {
                width: 100%;
                justify-content: center;
            }

            .maint-table {
                font-size: 12px;
            }

            .maint-table th,
            .maint-table td {
                padding: 12px 10px;
            }
        }
    </style>

    <div class="maint-header">
        <h1>
            <i class="fas fa-tools"></i>
            Maintenance Requests
        </h1>
        <a href="{{ route('maintenance.create') }}" class="maint-new-btn">
            <i class="fas fa-plus"></i> New Request
        </a>
    </div>

    <!-- Filters -->
    <div class="filter-card">
        <div class="filter-title">
            <i class="fas fa-filter"></i>
            Filter Requests
        </div>
        <form method="GET" action="{{ route('maintenance.index') }}">
            <div class="filter-row">
                <div class="form-group-maint">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="">All Statuses</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                </div>
                <div class="form-group-maint">
                    <label for="priority">Priority</label>
                    <select id="priority" name="priority">
                        <option value="">All Priorities</option>
                        <option value="low" {{ request('priority') === 'low' ? 'selected' : '' }}>Low</option>
                        <option value="medium" {{ request('priority') === 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="high" {{ request('priority') === 'high' ? 'selected' : '' }}>High</option>
                        <option value="urgent" {{ request('priority') === 'urgent' ? 'selected' : '' }}>Urgent</option>
                    </select>
                </div>
                <div class="filter-buttons">
                    <button type="submit" class="btn-filter primary">
                        <i class="fas fa-search"></i> Filter
                    </button>
                    <a href="{{ route('maintenance.index') }}" class="btn-filter secondary">
                        <i class="fas fa-times"></i> Clear
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Requests Table -->
    <div class="table-card">
        <div class="table-card-header">
            <i class="fas fa-list"></i>
            Maintenance Requests
        </div>
        <div style="overflow-x: auto;">
            <table class="maint-table">
                <thead>
                    <tr>
                        <th>Request Code</th>
                        <th>Room</th>
                        <th>Type</th>
                        <th>Description</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Assigned To</th>
                        <th>Created</th>
                        <th style="text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($requests as $request)
                        <tr>
                            <td><span class="request-code">{{ $request->request_code }}</span></td>
                            <td><strong>{{ $request->room->room_number }}</strong></td>
                            <td>{{ $request->type }}</td>
                            <td style="max-width: 200px; color: #666;">{{ Str::limit($request->description, 40) }}</td>
                            <td>
                                <span class="badge-maint badge-{{ $request->priority }}">
                                    {{ ucfirst($request->priority) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge-maint badge-{{ str_replace('_', '', $request->status) }}">
                                    {{ ucfirst(str_replace('_', ' ', $request->status)) }}
                                </span>
                            </td>
                            <td>{{ $request->assigned_to ?? '—' }}</td>
                            <td>{{ $request->created_at->format('M d, Y') }}</td>
                            <td style="text-align: center;">
                                <div class="action-buttons">
                                    <a href="{{ route('maintenance.show', $request) }}" class="btn-action-maint view" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('maintenance.edit', $request) }}" class="btn-action-maint edit" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    @if($request->status === 'completed')
                                        <form action="{{ route('maintenance.archive', $request) }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn-action-maint archive" title="Archive">
                                                <i class="fas fa-archive"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9">
                                <div class="empty-state">
                                    <i class="fas fa-inbox"></i>
                                    <p>No maintenance requests found</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($requests->count() > 0)
            <div class="pagination-section">
                {{ $requests->links() }}
            </div>
        @endif
    </div>
@endsection
