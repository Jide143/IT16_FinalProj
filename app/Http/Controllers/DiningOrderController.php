<?php

namespace App\Http\Controllers;

use App\Models\DiningOrder;
use App\Models\MenuItem;
use App\Models\Reservation;
use App\Models\ArchivedDiningOrder;
use App\Models\FinancialRecord;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class DiningOrderController extends Controller
{
    public function index(Request $request): View
    {
        $query = DiningOrder::with('reservation');

        // Exclude archived dining orders
        $archivedOrderIds = ArchivedDiningOrder::pluck('dining_order_id')->toArray();
        $query->whereNotIn('id', $archivedOrderIds);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(20);
        return view('dining.index', compact('orders'));
    }

    public function create(): View
    {
        $reservations = Reservation::where('status', 'checked_in')->get();
        $menuItems = MenuItem::where('status', 'available')->get();

        return view('dining.create', compact('reservations', 'menuItems'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'reservation_id' => 'nullable|exists:reservations,id',
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|exists:menu_items,id',
            'items.*.quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        // Calculate total
        $items = [];
        $total = 0;

        foreach ($validated['items'] as $item) {
            $menuItem = MenuItem::find($item['id']);
            $itemTotal = $menuItem->price * $item['quantity'];
            $total += $itemTotal;
            $items[] = [
                'id' => $menuItem->id,
                'name' => $menuItem->name,
                'quantity' => $item['quantity'],
                'price' => $menuItem->price,
            ];
        }

        $order = DiningOrder::create([
            'order_code' => 'ORD-' . Str::upper(Str::random(8)),
            'reservation_id' => $validated['reservation_id'],
            'items_json' => json_encode($items),
            'total_amount' => $total,
            'status' => 'pending',
            'notes' => $validated['notes'],
        ]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'create',
            'module' => 'dining_orders',
            'description' => 'Created dining order ' . $order->order_code,
            'ip_address' => request()->ip(),
        ]);

        return redirect()->route('dining.index')->with('success', 'Dining order created successfully!');
    }

    public function show(DiningOrder $order): View
    {
        return view('dining.show', compact('order'));
    }

    public function updateStatus(Request $request, DiningOrder $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,preparing,delivered,cancelled',
        ]);

        $order->update($validated);

        if ($validated['status'] === 'delivered') {
            $order->update(['delivered_at' => now()]);

            // Record income if not already recorded
            if (!FinancialRecord::where('dining_order_id', $order->id)->exists()) {
                FinancialRecord::create([
                    'type' => 'income',
                    'category' => 'dining',
                    'amount' => $order->total_amount,
                    'description' => 'Dining order: ' . $order->order_code,
                    'dining_order_id' => $order->id,
                    'record_date' => now()->toDateString(),
                ]);
            }
        }

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'update_status',
            'module' => 'dining_orders',
            'description' => 'Updated dining order ' . $order->order_code . ' to ' . $validated['status'],
            'ip_address' => request()->ip(),
        ]);

        return redirect()->route('dining.index')->with('success', 'Order status updated successfully!');
    }

    public function destroy(DiningOrder $order): RedirectResponse
    {
        $order->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete',
            'module' => 'dining_orders',
            'description' => 'Deleted dining order ' . $order->order_code,
            'ip_address' => request()->ip(),
        ]);

        return redirect()->route('dining.index')->with('success', 'Dining order deleted successfully!');
    }

    public function archive(DiningOrder $order): RedirectResponse
    {
        // Check if order is delivered
        if ($order->status !== 'delivered') {
            return redirect()->back()->with('error', 'Only delivered orders can be archived.');
        }

        // Get guest name from reservation if available
        $guestFirstName = null;
        $guestLastName = null;
        if ($order->reservation) {
            $guestFirstName = $order->reservation->guest_first_name;
            $guestLastName = $order->reservation->guest_last_name;
        }

        // Create archived dining order record
        ArchivedDiningOrder::create([
            'dining_order_id' => $order->id,
            'order_code' => $order->order_code,
            'guest_first_name' => $guestFirstName,
            'guest_last_name' => $guestLastName,
            'items_json' => $order->items_json,
            'total_amount' => $order->total_amount,
            'archived_at' => now(),
            'notes' => $order->notes,
        ]);

        // Log the activity
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'archive',
            'module' => 'dining_orders',
            'description' => 'Archived dining order ' . $order->order_code,
            'ip_address' => request()->ip(),
        ]);

        return redirect()->route('dining.index')->with('success', 'Dining order archived successfully!');
    }
}
