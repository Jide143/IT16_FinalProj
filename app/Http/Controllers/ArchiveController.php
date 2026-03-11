<?php

namespace App\Http\Controllers;

use App\Models\Archive;
use App\Models\Reservation;
use App\Models\DiningOrder;
use App\Models\ArchivedDiningOrder;
use App\Models\ArchivedHousekeeping;
use App\Models\FinancialRecord;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ArchiveController extends Controller
{
    public function index(Request $request): View
    {
        // Guest Archives Query
        $guestQuery = Archive::query();
        if ($request->filled('guest_name')) {
            $guestQuery->where(function ($q) use ($request) {
                $q->where('guest_first_name', 'like', '%' . $request->guest_name . '%')
                    ->orWhere('guest_last_name', 'like', '%' . $request->guest_name . '%');
            });
        }
        if ($request->filled('start_date')) {
            $guestQuery->where('check_in_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $guestQuery->where('check_out_date', '<=', $request->end_date . ' 23:59:59');
        }
        $guestArchives = $guestQuery->orderBy('archived_at', 'desc')->paginate(20, ['*'], 'guest_page');

        // Dining Orders Query
        $diningQuery = ArchivedDiningOrder::query();
        if ($request->filled('guest_name')) {
            $diningQuery->where(function ($q) use ($request) {
                $q->where('guest_first_name', 'like', '%' . $request->guest_name . '%')
                    ->orWhere('guest_last_name', 'like', '%' . $request->guest_name . '%');
            });
        }
        if ($request->filled('order_code')) {
            $diningQuery->where('order_code', 'like', '%' . $request->order_code . '%');
        }
        $diningArchives = $diningQuery->orderBy('archived_at', 'desc')->paginate(20, ['*'], 'dining_page');

        // Housekeeping Archives Query
        $housekeepingQuery = ArchivedHousekeeping::query();
        if ($request->filled('room_number')) {
            $housekeepingQuery->where('room_number', 'like', '%' . $request->room_number . '%');
        }
        if ($request->filled('type')) {
            $housekeepingQuery->where('type', 'like', '%' . $request->type . '%');
        }
        $housekeepingArchives = $housekeepingQuery->orderBy('archived_at', 'desc')->paginate(20, ['*'], 'housekeeping_page');

        return view('settings.unified-archives', compact('guestArchives', 'diningArchives', 'housekeepingArchives'));
    }

    public function show(Archive $archive): View
    {
        return view('settings.archives.show', compact('archive'));
    }

    public function archive(Reservation $reservation): RedirectResponse
    {
        // Check if reservation is checked out
        if ($reservation->status !== 'checked_out') {
            return redirect()->back()->with('error', 'Only checked-out reservations can be archived.');
        }

        // Get dining orders for this reservation
        $diningOrders = DiningOrder::where('reservation_id', $reservation->id)
            ->where('status', 'delivered')
            ->get();
        
        $diningOrdersTotal = $diningOrders->sum('total_amount');
        $diningOrdersCount = $diningOrders->count();

        // Get financial records for this reservation
        $financialRecords = FinancialRecord::where('reservation_id', $reservation->id)->get();
        $transactionsTotal = $financialRecords->sum('amount');
        $transactionsCount = $financialRecords->count();

        // Create archive record
        $archive = Archive::create([
            'reservation_id' => $reservation->id,
            'guest_first_name' => $reservation->guest_first_name,
            'guest_last_name' => $reservation->guest_last_name,
            'guest_phone' => $reservation->guest_phone,
            'room_number' => $reservation->room->room_number,
            'check_in_date' => $reservation->check_in,
            'check_out_date' => $reservation->check_out,
            'total_room_charge' => $reservation->total_amount,
            'dining_orders_count' => $diningOrdersCount,
            'dining_orders_total' => $diningOrdersTotal,
            'transactions_count' => $transactionsCount,
            'transactions_total' => $transactionsTotal,
            'total_amount' => $reservation->total_amount + $diningOrdersTotal + $transactionsTotal,
            'archived_at' => now(),
            'notes' => $reservation->notes,
        ]);

        // Log the activity
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'archive',
            'module' => 'reservations',
            'description' => 'Archived reservation #' . $reservation->reservation_code . ' for ' . $reservation->guest_first_name . ' ' . $reservation->guest_last_name,
            'ip_address' => request()->ip(),
        ]);

        return back()->with('success', 'Reservation archived successfully!');
    }

    public function destroy(Archive $archive): RedirectResponse
    {
        $guestName = $archive->guest_first_name . ' ' . $archive->guest_last_name;
        $archive->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete',
            'module' => 'archives',
            'description' => 'Deleted archive for ' . $guestName,
            'ip_address' => request()->ip(),
        ]);

        return redirect()->route('settings.archives.index')->with('success', 'Archive deleted successfully!');
    }

    public function archivedDiningOrders(Request $request): View
    {
        $query = ArchivedDiningOrder::query();

        // Filter by guest name
        if ($request->filled('guest_name')) {
            $query->where(function ($q) use ($request) {
                $q->where('guest_first_name', 'like', '%' . $request->guest_name . '%')
                    ->orWhere('guest_last_name', 'like', '%' . $request->guest_name . '%');
            });
        }

        // Filter by order code
        if ($request->filled('order_code')) {
            $query->where('order_code', 'like', '%' . $request->order_code . '%');
        }

        $archivedOrders = $query->orderBy('archived_at', 'desc')->paginate(20);

        return view('settings.archived-dining-orders.index', compact('archivedOrders'));
    }

    public function showArchivedDiningOrder(ArchivedDiningOrder $archivedOrder): View
    {
        return view('settings.archived-dining-orders.show', compact('archivedOrder'));
    }

    public function destroyArchivedDiningOrder(ArchivedDiningOrder $archivedOrder): RedirectResponse
    {
        $orderCode = $archivedOrder->order_code;
        $archivedOrder->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete',
            'module' => 'archived_dining_orders',
            'description' => 'Deleted archived dining order ' . $orderCode,
            'ip_address' => request()->ip(),
        ]);

        return redirect()->route('settings.archives.index')->with('success', 'Archived dining order deleted successfully!');
    }

    public function destroyArchivedHousekeeping(ArchivedHousekeeping $archivedHousekeeping): RedirectResponse
    {
        $requestCode = $archivedHousekeeping->request_code;
        $archivedHousekeeping->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete',
            'module' => 'archived_housekeeping',
            'description' => 'Deleted archived housekeeping request ' . $requestCode,
            'ip_address' => request()->ip(),
        ]);

        return redirect()->route('settings.archives.index')->with('success', 'Archived housekeeping request deleted successfully!');
    }
}
