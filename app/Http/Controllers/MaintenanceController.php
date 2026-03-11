<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceRequest;
use App\Models\Room;
use App\Models\User;
use App\Models\ArchivedHousekeeping;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class MaintenanceController extends Controller
{
    public function index(Request $request): View
    {
        $query = MaintenanceRequest::with('room');

        // Exclude archived housekeeping requests
        $archivedRequestIds = ArchivedHousekeeping::pluck('maintenance_request_id')->toArray();
        $query->whereNotIn('id', $archivedRequestIds);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        $requests = $query->orderBy('created_at', 'desc')->paginate(20);
        return view('maintenance.index', compact('requests'));
    }

    public function create(): View
    {
        $rooms = Room::all();
        return view('maintenance.create', compact('rooms'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'type' => 'required|in:Cleaning,Plumbing,AC Repair,Electrical,Garden/Pool',
            'description' => 'nullable|string',
            'priority' => 'required|in:low,medium,high,urgent',
            'assigned_to' => 'nullable|string|max:100',
        ]);

        $request = MaintenanceRequest::create([
            'request_code' => 'MNT-' . Str::upper(Str::random(8)),
            'room_id' => $validated['room_id'],
            'type' => $validated['type'],
            'description' => $validated['description'] ?? '',
            'priority' => $validated['priority'],
            'assigned_to' => $validated['assigned_to'] ?? '',
            'status' => 'pending',
        ]);

        // Update room status if needed
        Room::find($validated['room_id'])->update(['status' => 'maintenance']);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'create',
            'module' => 'maintenance',
            'description' => 'Created maintenance request ' . $request->request_code,
            'ip_address' => request()->ip(),
        ]);

        return redirect()->route('maintenance.show', $request)->with('success', 'Maintenance request created successfully!');
    }

    public function show(MaintenanceRequest $maintenance): View
    {
        $maintenance->load('room');
        return view('maintenance.show', compact('maintenance'));
    }

    public function edit(MaintenanceRequest $maintenance): View
    {
        $rooms = Room::all();
        return view('maintenance.edit', compact('maintenance', 'rooms'));
    }

    public function update(Request $request, MaintenanceRequest $maintenance): RedirectResponse
    {
        $validated = $request->validate([
            'type' => 'required|in:Cleaning,Plumbing,AC Repair,Electrical,Garden/Pool',
            'description' => 'nullable|string',
            'priority' => 'required|in:low,medium,high,urgent',
            'status' => 'required|in:pending,in_progress,completed,cancelled',
            'assigned_to' => 'nullable|string|max:100',
        ]);

        // Provide defaults for nullable fields
        $validated['description'] = $validated['description'] ?? '';
        $validated['assigned_to'] = $validated['assigned_to'] ?? '';

        $maintenance->update($validated);

        if ($validated['status'] === 'completed') {
            $maintenance->update(['completed_at' => now()]);
            $maintenance->room->update(['status' => 'available']);
        }

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'update',
            'module' => 'maintenance',
            'description' => 'Updated maintenance request ' . $maintenance->request_code,
            'ip_address' => request()->ip(),
        ]);

        return redirect()->route('maintenance.index')->with('success', 'Maintenance request updated successfully!');
    }

    public function destroy(MaintenanceRequest $maintenance): RedirectResponse
    {
        $maintenance->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete',
            'module' => 'maintenance',
            'description' => 'Deleted maintenance request ' . $maintenance->request_code,
            'ip_address' => request()->ip(),
        ]);

        return redirect()->route('maintenance.index')->with('success', 'Maintenance request deleted successfully!');
    }

    public function archive(MaintenanceRequest $maintenance): RedirectResponse
    {
        // Check if request is completed
        if ($maintenance->status !== 'completed') {
            return redirect()->back()->with('error', 'Only completed requests can be archived.');
        }

        // Get assigned staff name if available
        $assignedToName = $maintenance->assigned_to;

        // Create archived housekeeping record
        ArchivedHousekeeping::create([
            'maintenance_request_id' => $maintenance->id,
            'request_code' => $maintenance->request_code,
            'room_number' => $maintenance->room->room_number,
            'type' => $maintenance->type,
            'description' => $maintenance->description,
            'priority' => $maintenance->priority,
            'assigned_to_name' => $assignedToName,
            'completion_notes' => $maintenance->completion_notes,
            'archived_at' => now(),
        ]);

        // Log the activity
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'archive',
            'module' => 'maintenance',
            'description' => 'Archived maintenance request ' . $maintenance->request_code,
            'ip_address' => request()->ip(),
        ]);

        return redirect()->route('maintenance.index')->with('success', 'Maintenance request archived successfully!');
    }
}
