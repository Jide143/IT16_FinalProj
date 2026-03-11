@extends('layout')

@section('title', 'Create Maintenance Request')
@section('page-title', 'New Maintenance Request')

@section('content')
    <style>
        .form-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .card-header-custom {
            background: linear-gradient(135deg, var(--ocean-blue) 0%, #0a4a7d 100%);
            color: white;
            padding: 30px;
            border-radius: 12px 12px 0 0;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .card-header-custom i {
            font-size: 32px;
            opacity: 0.9;
        }

        .card-header-custom h1 {
            font-size: 24px;
            font-weight: 700;
            margin: 0;
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 3px solid var(--ocean-blue);
        }

        .section-header i {
            font-size: 22px;
            color: var(--ocean-blue);
        }

        .section-header h2 {
            font-size: 16px;
            font-weight: 700;
            color: var(--dark-gray);
            margin: 0;
        }

        .form-section {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 25px;
            border: 2px solid #F0F0F0;
            transition: all 0.3s ease;
        }

        .form-section:hover {
            border-color: var(--ocean-blue);
            box-shadow: 0 4px 12px rgba(14, 107, 168, 0.1);
        }

        .form-group label {
            font-weight: 700;
            font-size: 13px;
            color: var(--dark-gray);
            margin-bottom: 10px;
            display: block;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 14px;
            border: 2px solid #E0E0E0;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--ocean-blue);
            box-shadow: 0 0 0 4px rgba(14, 107, 168, 0.1);
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .required-asterisk {
            color: #E74C3C;
            font-weight: 700;
        }

        .error-message {
            color: #E74C3C;
            font-size: 12px;
            margin-top: 6px;
            display: block;
        }

        .priority-indicator {
            display: inline-block;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin-right: 6px;
        }

        .priority-low {
            background: #4CAF50;
        }

        .priority-medium {
            background: #FFC107;
        }

        .priority-high {
            background: #FF9800;
        }

        .priority-urgent {
            background: #F44336;
        }

        .info-box {
            background: linear-gradient(135deg, #E3F2FD 0%, #F3E5F5 100%);
            border-radius: 12px;
            padding: 16px;
            border-left: 4px solid var(--ocean-blue);
            margin-bottom: 20px;
            font-size: 13px;
            color: #0D47A1;
        }

        .info-box i {
            margin-right: 8px;
            color: var(--ocean-blue);
        }

        .type-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px solid #E0E0E0;
        }

        .type-badge {
            background: #F0F0F0;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            color: #666;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .button-group {
            display: flex;
            gap: 12px;
            margin-top: 40px;
        }

        .btn-submit {
            flex: 1;
            padding: 14px 24px;
            font-size: 15px;
            font-weight: 700;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-submit.primary {
            background: linear-gradient(135deg, var(--ocean-blue) 0%, #0a4a7d 100%);
            color: white;
        }

        .btn-submit.primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(14, 107, 168, 0.3);
        }

        .btn-submit.secondary {
            background: #F0F0F0;
            color: var(--dark-gray);
            text-decoration: none;
        }

        .btn-submit.secondary:hover {
            background: #E0E0E0;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }

            .card-header-custom {
                padding: 20px;
            }

            .card-header-custom h1 {
                font-size: 20px;
            }

            .button-group {
                flex-direction: column;
            }

            .type-badges {
                flex-direction: column;
            }

            .type-badge {
                width: 100%;
                justify-content: flex-start;
            }
        }
    </style>

    <div class="form-container">
        <div class="card">
            <div class="card-header-custom">
                <i class="fas fa-wrench"></i>
                <h1>New Maintenance Request</h1>
            </div>
            <div class="card-body" style="padding: 30px;">
                <form action="{{ route('maintenance.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Information Box -->
                    <div class="info-box">
                        <i class="fas fa-info-circle"></i>
                        Submit a new maintenance request for room issues. Priority levels help staff prioritize repairs.
                    </div>

                    <!-- Request Location Section -->
                    <div class="form-section">
                        <div class="section-header">
                            <i class="fas fa-map-pin"></i>
                            <h2>Request Location</h2>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="room_id">
                                    Room <span class="required-asterisk">*</span>
                                </label>
                                <select id="room_id" name="room_id" required>
                                    <option value="">Select a Room</option>
                                    @foreach($rooms as $room)
                                        <option value="{{ $room->id }}" {{ old('room_id') == $room->id ? 'selected' : '' }}>
                                            Room {{ $room->room_number }} - {{ $room->roomType->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('room_id')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Request Type Section -->
                    <div class="form-section">
                        <div class="section-header">
                            <i class="fas fa-tools"></i>
                            <h2>Request Type & Priority</h2>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="type">
                                    Issue Type <span class="required-asterisk">*</span>
                                </label>
                                <select id="type" name="type" required>
                                    <option value="">Select Issue Type</option>
                                    <option value="Cleaning" {{ old('type') === 'Cleaning' ? 'selected' : '' }}>Cleaning</option>
                                    <option value="Plumbing" {{ old('type') === 'Plumbing' ? 'selected' : '' }}>Plumbing</option>
                                    <option value="AC Repair" {{ old('type') === 'AC Repair' ? 'selected' : '' }}>AC Repair</option>
                                    <option value="Electrical" {{ old('type') === 'Electrical' ? 'selected' : '' }}>Electrical</option>
                                    <option value="Garden/Pool" {{ old('type') === 'Garden/Pool' ? 'selected' : '' }}>Garden/Pool</option>
                                </select>

                                @error('type')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="priority">
                                    Priority Level <span class="required-asterisk">*</span>
                                </label>
                                <select id="priority" name="priority" required onchange="updatePriorityIndicator()">
                                    <option value="low" {{ old('priority') === 'low' ? 'selected' : '' }}>Low</option>
                                    <option value="medium" {{ old('priority') === 'medium' ? 'selected' : '' }}>Medium</option>
                                    <option value="high" {{ old('priority') === 'high' ? 'selected' : '' }}>High</option>
                                    <option value="urgent" {{ old('priority') === 'urgent' ? 'selected' : '' }}>Urgent</option>
                                </select>
                                <div style="margin-top: 12px; padding-top: 12px; border-top: 1px solid #E0E0E0;">
                                    <label style="font-size: 11px; text-transform: uppercase; color: #999; font-weight: 700; margin-bottom: 8px; display: block;">Priority Indicator</label>
                                    <div>
                                        <span class="priority-indicator" id="priorityIndicator"></span>
                                        <span id="priorityText" style="font-weight: 700; font-size: 14px;"></span>
                                    </div>
                                </div>
                                @error('priority')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Assignment Section -->
                    <div class="form-section">
                        <div class="section-header">
                            <i class="fas fa-user-check"></i>
                            <h2>Assignment</h2>
                        </div>

                        <div class="form-group">
                            <label for="assigned_to">Assign To Staff Member</label>
                            <input type="text" id="assigned_to" name="assigned_to" placeholder="Enter staff member name..." value="{{ old('assigned_to') }}" maxlength="100">
                            <small style="color: #999; display: block; margin-top: 6px;">Optional: Enter the name of the staff member to assign this task</small>
                            @error('assigned_to')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Description Section -->
                    <div class="form-section">
                        <div class="section-header">
                            <i class="fas fa-align-left"></i>
                            <h2>Issue Details</h2>
                        </div>

                        <div class="form-group">
                            <label for="description">
                                Description
                            </label>
                            <textarea id="description" name="description" placeholder="Describe the issue in detail. Include any symptoms or observations..." style="min-height: 120px; resize: vertical;">{{ old('description') }}</textarea>
                            <small style="color: #999; display: block; margin-top: 6px;">Optional: Add any notes or observations about the maintenance issue</small>
                            @error('description')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="button-group">
                        <button type="submit" class="btn-submit primary">
                            <i class="fas fa-save"></i> Submit Request
                        </button>
                        <a href="{{ route('maintenance.index') }}" class="btn-submit secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function updatePriorityIndicator() {
            const priority = document.getElementById('priority').value;
            const indicator = document.getElementById('priorityIndicator');
            const text = document.getElementById('priorityText');
            
            const priorityConfig = {
                'low': { class: 'priority-low', text: 'Low Priority' },
                'medium': { class: 'priority-medium', text: 'Medium Priority' },
                'high': { class: 'priority-high', text: 'High Priority' },
                'urgent': { class: 'priority-urgent', text: 'Urgent' }
            };

            const config = priorityConfig[priority] || priorityConfig['medium'];
            indicator.className = 'priority-indicator ' + config.class;
            text.textContent = config.text;
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', () => {
            updatePriorityIndicator();
        });
    </script>
@endsection
