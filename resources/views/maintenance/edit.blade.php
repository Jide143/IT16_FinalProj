@extends('layout')

@section('title', 'Edit Maintenance Request')
@section('page-title', 'Edit Request')

@section('content')
    <div class="card">
        <div class="card-header">Edit Maintenance Request {{ $maintenance->request_code }}</div>
        <div class="card-body">
            <form action="{{ route('maintenance.update', $maintenance) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-row">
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
                </div>

                <div class="form-row">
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
                        <label for="assigned_to">Assign To</label>
                        <input type="text" id="assigned_to" name="assigned_to" placeholder="Enter staff member name..." value="{{ $maintenance->assigned_to ?? old('assigned_to') }}" maxlength="100">
                        <small style="color: #999; display: block; margin-top: 6px;">Optional: Enter the name of the staff member</small>
                    </div>
                </div>

                <div class="form-group">
                    <label for="description">Description <span style="color: #999; font-weight: 400;">(Optional)</span></label>
                    <textarea id="description" name="description">{{ $maintenance->description }}</textarea>
                </div>

                <div style="display: flex; gap: 10px; margin-top: 30px;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Request
                    </button>
                    <a href="{{ route('maintenance.show', $maintenance) }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
