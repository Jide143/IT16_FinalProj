<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Room;
use App\Models\DiningOrder;
use App\Models\MaintenanceRequest;
use App\Models\FinancialRecord;
use App\Models\ActivityLog;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function adminDashboard(): View
    {
        $today = Carbon::now()->toDateString();

        // Today's Summary
        $totalReservationsToday = Reservation::whereDate('created_at', $today)->count();
        $guestsCheckedIn = Reservation::where('status', 'checked_in')->count();
        $totalIncomeToday = FinancialRecord::where('type', 'income')
            ->whereDate('record_date', $today)
            ->sum('amount');

        // Room Status
        $availableRooms = Room::where('status', 'available')->count();
        $reservedRooms = Room::where('status', 'reserved')->count();
        $occupiedRooms = Room::where('status', 'occupied')->count();
        $maintenanceRooms = Room::where('status', 'maintenance')->count();
        $cleaningRooms = Room::where('status', 'cleaning')->count();
        $totalRooms = Room::count();

        // Recent Reservations
        $recentReservations = Reservation::with('room')
            ->orderBy('created_at', 'desc')
            ->paginate(5, ['*'], 'reservations_page');

        // Staff Activity
        $staffActivity = ActivityLog::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(5, ['*'], 'activity_page');

        // Financial Data (Weekly)
        $weeklyIncome = FinancialRecord::where('type', 'income')
            ->where('record_date', '>=', Carbon::now()->startOfWeek())
            ->groupBy('record_date')
            ->selectRaw('DATE(record_date) as date, SUM(amount) as total')
            ->get();

        // Income by Category
        $incomeByCategory = FinancialRecord::where('type', 'income')
            ->groupBy('category')
            ->selectRaw('category, SUM(amount) as total')
            ->get();

        return view('admin.dashboard', compact(
            'totalReservationsToday',
            'guestsCheckedIn',
            'totalIncomeToday',
            'availableRooms',
            'reservedRooms',
            'occupiedRooms',
            'maintenanceRooms',
            'cleaningRooms',
            'totalRooms',
            'recentReservations',
            'staffActivity',
            'weeklyIncome',
            'incomeByCategory'
        ));
    }

    public function staffDashboard(): View
    {
        // Pending Check-ins
        $pendingCheckIns = Reservation::where('status', 'reserved')
            ->where('check_in', '<=', Carbon::now()->addDay())
            ->with('room')
            ->limit(5)
            ->get();

        // Pending Check-outs
        $pendingCheckOuts = Reservation::where('status', 'checked_in')
            ->with('room')
            ->limit(5)
            ->get();

        // Pending Dining Orders
        $pendingDiningOrders = DiningOrder::where('status', '!=', 'delivered')
            ->with('reservation')
            ->limit(5)
            ->get();

        // Pending Maintenance
        $pendingMaintenance = MaintenanceRequest::where('status', '!=', 'completed')
            ->with('room')
            ->limit(5)
            ->get();

        // Available Rooms
        $availableRooms = Room::where('status', 'available')->count();

        // Rooms Needing Cleaning (checked out, not yet cleaned)
        $roomsNeedingCleaning = Room::where('status', 'dirty')
            ->with('roomType')
            ->limit(5)
            ->get();

        $dirtyRoomsCount = Room::where('status', 'dirty')->count();

        return view('staff.dashboard', compact(
            'pendingCheckIns',
            'pendingCheckOuts',
            'pendingDiningOrders',
            'pendingMaintenance',
            'availableRooms',
            'roomsNeedingCleaning',
            'dirtyRoomsCount'
        ));
    }
}
