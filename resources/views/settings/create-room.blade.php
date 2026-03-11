@extends('layout')

@section('title', 'Create Room')
@section('page-title', 'Add New Room')

@section('content')
    <style>
        .form-container {
            max-width: 700px;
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
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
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

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-available {
            background: #E8F5E9;
            color: #2E7D32;
        }

        .status-reserved {
            background: #E3F2FD;
            color: #0D47A1;
        }

        .status-occupied {
            background: #FFEBEE;
            color: #B71C1C;
        }

        .status-cleaning {
            background: #FFF3E0;
            color: #E65100;
        }

        .status-maintenance {
            background: #F3E5F5;
            color: #6A1B9A;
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
        }
    </style>

    <div class="form-container">
        <div class="card">
            <div class="card-header-custom">
                <i class="fas fa-door-open"></i>
                <h1>Add New Room</h1>
            </div>
            <div class="card-body" style="padding: 30px;">
                <form action="{{ route('settings.store-room') }}" method="POST">
                    @csrf

                    <!-- Information Box -->
                    <div class="info-box">
                        <i class="fas fa-info-circle"></i>
                        Fill in the room details below. All fields marked with <span class="required-asterisk">*</span> are required.
                    </div>

                    <!-- Room Details Section -->
                    <div class="form-section">
                        <div class="section-header">
                            <i class="fas fa-info-circle"></i>
                            <h2>Room Details</h2>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="room_number">
                                    Room Number <span class="required-asterisk">*</span>
                                </label>
                                <input type="text" id="room_number" name="room_number" placeholder="e.g., 101, 102, 201" required value="{{ old('room_number') }}">
                                <small style="color: #999; display: block; margin-top: 6px;">Enter a unique room identifier</small>
                                @error('room_number')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="room_type_id">
                                    Room Type <span class="required-asterisk">*</span>
                                </label>
                                <select id="room_type_id" name="room_type_id" required>
                                    <option value="">Select a Room Type</option>
                                    @foreach($roomTypes as $type)
                                        <option value="{{ $type->id }}" {{ old('room_type_id') == $type->id ? 'selected' : '' }}>
                                            {{ $type->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('room_type_id')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="floor">Floor Number</label>
                                <input type="number" id="floor" name="floor" placeholder="e.g., 1, 2, 3" value="{{ old('floor') }}">
                                <small style="color: #999; display: block; margin-top: 6px;">Optional floor assignment</small>
                            </div>
                        </div>
                    </div>

                    <!-- Status Section -->
                    <div class="form-section">
                        <div class="section-header">
                            <i class="fas fa-circle"></i>
                            <h2>Room Status</h2>
                        </div>

                        <div class="form-group">
                            <label for="status">
                                Current Status <span class="required-asterisk">*</span>
                            </label>
                            <select id="status" name="status" required onchange="updateStatusPreview()">
                                <option value="available" {{ old('status') === 'available' ? 'selected' : '' }}>✅ Available</option>
                                <option value="reserved" {{ old('status') === 'reserved' ? 'selected' : '' }}>📅 Reserved</option>
                                <option value="occupied" {{ old('status') === 'occupied' ? 'selected' : '' }}>👤 Occupied</option>
                                <option value="cleaning" {{ old('status') === 'cleaning' ? 'selected' : '' }}>🧹 Cleaning</option>
                                <option value="maintenance" {{ old('status') === 'maintenance' ? 'selected' : '' }}>🔧 Maintenance</option>
                            </select>
                            @error('status')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div style="margin-top: 15px;">
                            <label style="font-size: 12px; text-transform: uppercase; color: #999; font-weight: 700; margin-bottom: 8px; display: block;">Status Preview</label>
                            <span id="statusPreview" class="status-badge status-available">Available</span>
                        </div>
                    </div>

                    <!-- Notes Section -->
                    <div class="form-section">
                        <div class="section-header">
                            <i class="fas fa-sticky-note"></i>
                            <h2>Additional Notes</h2>
                        </div>

                        <div class="form-group">
                            <label for="notes">Room Notes</label>
                            <textarea id="notes" name="notes" placeholder="Add any special notes or remarks about this room..." style="min-height: 100px; resize: vertical;">{{ old('notes') }}</textarea>
                            <small style="color: #999; display: block; margin-top: 6px;">Optional: Include any special features, amenities, or issues</small>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="button-group">
                        <button type="submit" class="btn-submit primary">
                            <i class="fas fa-save"></i> Create Room
                        </button>
                        <a href="{{ route('rooms.index') }}" class="btn-submit secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function updateStatusPreview() {
            const status = document.getElementById('status').value;
            const preview = document.getElementById('statusPreview');
            
            const statusTexts = {
                'available': '✅ Available',
                'reserved': '📅 Reserved',
                'occupied': '👤 Occupied',
                'cleaning': '🧹 Cleaning',
                'maintenance': '🔧 Maintenance'
            };

            preview.textContent = statusTexts[status] || 'Available';
            preview.className = 'status-badge status-' + status;
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', () => {
            updateStatusPreview();
        });
    </script>
@endsection
