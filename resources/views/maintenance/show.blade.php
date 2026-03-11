@extends('layout')

@section('title', 'Maintenance Request Details')
@section('page-title', 'Request Details')

@section('content')
    <style>
        * {
            --primary: #0E6BA8;
            --primary-light: #E3F2FD;
            --border: #E8E8E8;
            --text-dark: #1a1a1a;
            --text-muted: #666;
            --bg-light: #F5F7FA;
        }

        .request-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Header */
        .request-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 32px;
            gap: 20px;
        }

        .header-left h1 {
            font-size: 32px;
            font-weight: 700;
            color: var(--text-dark);
            margin: 0 0 8px 0;
        }

        .request-meta {
            display: flex;
            gap: 16px;
            font-size: 13px;
            color: var(--text-muted);
        }

        .request-meta span {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .back-btn {
            padding: 11px 20px;
            background: var(--primary);
            border: none;
            border-radius: 8px;
            color: white;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
        }

        .back-btn:hover {
            background: #0a4a7d;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(14, 107, 168, 0.2);
        }

        /* Status Bar */
        .status-bar {
            background: white;
            border-radius: 12px;
            padding: 20px 24px;
            margin-bottom: 24px;
            border-left: 4px solid var(--primary);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .status-item {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .status-label {
            font-size: 12px;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-value {
            font-size: 15px;
            font-weight: 600;
            color: var(--text-dark);
        }

        .badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            width: fit-content;
        }

        .badge-low { background: #E8F5E9; color: #2E7D32; }
        .badge-medium { background: #FFF3E0; color: #E65100; }
        .badge-high { background: #FFE0B2; color: #E65100; }
        .badge-urgent { background: #FFEBEE; color: #C62828; }
        .badge-pending { background: #FFF3E0; color: #E65100; }
        .badge-in_progress { background: #E3F2FD; color: #1565C0; }
        .badge-completed { background: #C8E6C9; color: #2E7D32; }
        .badge-cancelled { background: #FFEBEE; color: #C62828; }

        /* Content Grid */
        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            margin-bottom: 24px;
        }

        @media (max-width: 900px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Cards */
        .card-modern {
            background: white;
            border-radius: 12px;
            padding: 24px;
            border: 1px solid var(--border);
            transition: all 0.3s ease;
        }

        .card-modern:hover {
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
        }

        .card-modern h3 {
            font-size: 14px;
            font-weight: 700;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 0 0 20px 0;
            padding-bottom: 12px;
            border-bottom: 2px solid var(--primary-light);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .card-modern i {
            font-size: 16px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid var(--bg-light);
        }

        .info-row:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .info-label {
            font-size: 12px;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .info-value {
            font-size: 14px;
            color: var(--text-dark);
            font-weight: 500;
            text-align: right;
        }

        /* Form Section */
        .form-card {
            background: white;
            border-radius: 12px;
            padding: 28px;
            border: 1px solid var(--border);
            margin-bottom: 24px;
        }

        .form-card h3 {
            font-size: 16px;
            font-weight: 700;
            color: var(--primary);
            margin: 0 0 24px 0;
            padding-bottom: 16px;
            border-bottom: 2px solid var(--primary-light);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }

        @media (max-width: 900px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            font-size: 12px;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 10px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            padding: 11px 14px;
            border: 2px solid var(--border);
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            background: white;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--primary-light);
        }

        .textarea-full {
            grid-column: 1 / -1;
            min-height: 100px;
        }

        /* Buttons */
        .button-group {
            display: flex;
            gap: 12px;
            margin-top: 28px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 11px 22px;
            border-radius: 8px;
            border: none;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: #0a4a7d;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(14, 107, 168, 0.3);
        }

        .btn-success {
            background: #4CAF50;
            color: white;
        }

        .btn-success:hover {
            background: #45a049;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(76, 175, 80, 0.3);
        }

        .btn-danger {
            background: #f44336;
            color: white;
        }

        .btn-danger:hover {
            background: #da190b;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(244, 67, 54, 0.3);
        }

        /* Notes Section */
        .notes-section {
            background: var(--bg-light);
            border-radius: 12px;
            padding: 20px 24px;
            margin-bottom: 24px;
            border-left: 4px solid #999;
        }

        .notes-section h4 {
            font-size: 13px;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 0 0 10px 0;
        }

        .notes-content {
            font-size: 14px;
            color: var(--text-dark);
            line-height: 1.6;
            white-space: pre-wrap;
            word-wrap: break-word;
        }
    </style>

    <div class="request-container">
        <!-- Header -->
        <div class="request-header">
            <div class="header-left">
                <h1>{{ $maintenance->request_code }}</h1>
                <div class="request-meta">
                    <span><i class="fas fa-calendar"></i> {{ $maintenance->created_at ? $maintenance->created_at->format('M d, Y') : 'N/A' }}</span>
                    <span><i class="fas fa-user"></i> {{ auth()->user()->name }}</span>
                </div>
            </div>
            <a href="{{ route('maintenance.index') }}" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>

        <!-- Status Bar -->
        <div class="status-bar">
            <div class="status-item">
                <span class="status-label">Priority</span>
                <span class="badge badge-{{ $maintenance->priority }}">{{ ucfirst($maintenance->priority) }}</span>
            </div>
            <div class="status-item">
                <span class="status-label">Status</span>
                <span class="badge badge-{{ str_replace('_', '', $maintenance->status) }}">{{ ucfirst(str_replace('_', ' ', $maintenance->status)) }}</span>
            </div>
            <div class="status-item">
                <span class="status-label">Type</span>
                <span class="status-value">{{ $maintenance->type }}</span>
            </div>
            <div class="status-item">
                <span class="status-label">Assigned To</span>
                <span class="status-value">{{ $maintenance->assigned_to ?? 'Unassigned' }}</span>
            </div>
        </div>

        <!-- Content Grid -->
        <div class="content-grid">
            <!-- Room & Dates -->
            <div class="card-modern">
                <h3><i class="fas fa-door-open"></i> Room Details</h3>
                <div class="info-row">
                    <span class="info-label">Room</span>
                    <span class="info-value">{{ $maintenance->room ? ($maintenance->room->room_number . ' - ' . $maintenance->room->roomType->name) : 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Created</span>
                    <span class="info-value">{{ $maintenance->created_at ? $maintenance->created_at->format('M d, Y h:i A') : 'N/A' }}</span>
                </div>
                @if($maintenance->completed_at)
                    <div class="info-row">
                        <span class="info-label">Completed</span>
                        <span class="info-value">{{ $maintenance->completed_at->format('M d, Y h:i A') }}</span>
                    </div>
                @endif
            </div>

            <!-- Summary -->
            <div class="card-modern">
                <h3><i class="fas fa-list"></i> Summary</h3>
                <div class="info-row">
                    <span class="info-label">Type</span>
                    <span class="info-value">{{ $maintenance->type }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Priority</span>
                    <span class="info-value"><span class="badge badge-{{ $maintenance->priority }}">{{ ucfirst($maintenance->priority) }}</span></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Status</span>
                    <span class="info-value"><span class="badge badge-{{ str_replace('_', '', $maintenance->status) }}">{{ ucfirst(str_replace('_', ' ', $maintenance->status)) }}</span></span>
                </div>
            </div>
        </div>

        <!-- Notes Section -->
        @if($maintenance->description)
            <div class="notes-section">
                <h4><i class="fas fa-sticky-note"></i> Notes</h4>
                <div class="notes-content">{{ $maintenance->description }}</div>
            </div>
        @endif

        @if($maintenance->completion_notes)
            <div class="notes-section" style="border-left-color: #4CAF50; background: #F1F8F4;">
                <h4 style="color: #2E7D32;"><i class="fas fa-check-circle"></i> Completion Notes</h4>
                <div class="notes-content">{{ $maintenance->completion_notes }}</div>
            </div>
        @endif

        <!-- Update Form -->
        <form action="{{ route('maintenance.update', $maintenance) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-card">
                <h3><i class="fas fa-edit"></i> Update Request</h3>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="type">Request Type</label>
                        <select id="type" name="type" required>
                            <option value="Cleaning" {{ $maintenance->type === 'Cleaning' ? 'selected' : '' }}>Cleaning</option>
                            <option value="Plumbing" {{ $maintenance->type === 'Plumbing' ? 'selected' : '' }}>Plumbing</option>
                            <option value="AC Repair" {{ $maintenance->type === 'AC Repair' ? 'selected' : '' }}>AC Repair</option>
                            <option value="Electrical" {{ $maintenance->type === 'Electrical' ? 'selected' : '' }}>Electrical</option>
                            <option value="Garden/Pool" {{ $maintenance->type === 'Garden/Pool' ? 'selected' : '' }}>Garden/Pool</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="priority">Priority</label>
                        <select id="priority" name="priority" required>
                            <option value="low" {{ $maintenance->priority === 'low' ? 'selected' : '' }}>Low</option>
                            <option value="medium" {{ $maintenance->priority === 'medium' ? 'selected' : '' }}>Medium</option>
                            <option value="high" {{ $maintenance->priority === 'high' ? 'selected' : '' }}>High</option>
                            <option value="urgent" {{ $maintenance->priority === 'urgent' ? 'selected' : '' }}>Urgent</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status" required>
                            <option value="pending" {{ $maintenance->status === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="in_progress" {{ $maintenance->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="completed" {{ $maintenance->status === 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ $maintenance->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="assigned_to">Assigned To</label>
                        <input type="text" id="assigned_to" name="assigned_to" placeholder="Staff name..." value="{{ $maintenance->assigned_to ?? old('assigned_to') }}" maxlength="100">
                    </div>

                    <div class="form-group textarea-full">
                        <label for="description">Notes <span style="color: #999; font-weight: 400;">(Optional)</span></label>
                        <textarea id="description" name="description" placeholder="Add any notes or observations...">{{ $maintenance->description }}</textarea>
                    </div>
                </div>

                <div class="button-group">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection
