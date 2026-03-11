<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\Archive;
use App\Models\ActivityLog;
use App\Models\DiningOrder;
use App\Models\FinancialRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ReservationController extends Controller
{
    public function index(Request $request): View
    {
        $query = Reservation::with('room');

        // Exclude archived reservations
        $archivedReservationIds = Archive::pluck('reservation_id')->toArray();
        $query->whereNotIn('id', $archivedReservationIds);

        if ($request->filled('date')) {
            $query->whereDate('check_in', $request->date);
        }

        if ($request->filled('room_type')) {
            $query->whereHas('room', function ($q) {
                $q->where('room_type_id', request('room_type'));
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $reservations = $query->orderBy('check_in', 'desc')->paginate(15);
        $roomTypes = RoomType::all();

        return view('reservations.index', compact('reservations', 'roomTypes'));
    }

    public function create(): View
    {
        $roomTypes = RoomType::where('status', 'active')->get();
        return view('reservations.create', compact('roomTypes'));
    }

    public function store(Request $request): RedirectResponse
      {
          $validated = $request->validate([
              'guest_first_name' => 'required|string',
              'guest_last_name' => 'required|string',
              'guest_phone' => 'required|regex:/^09\d{9}$/|unique:reservations',
              'room_type_id' => 'required|exists:room_types,id',
              'room_id' => 'required|exists:rooms,id',
              'check_in' => 'required|date_format:Y-m-d\TH:i',
              'check_out' => 'required|date_format:Y-m-d\TH:i|after:check_in',
              'number_of_guests' => 'required|integer|min:1',
              'downpayment' => 'required|numeric|min:0',
              'payment_method' => 'required|in:cash,gcash',
              'gcash_reference' => 'nullable|string|required_if:payment_method,gcash|regex:/^\d{9}$/',
              'notes' => 'nullable|string',
          ], [
              'gcash_reference.required_if' => 'GCash reference number is required when payment method is GCash.',
              'gcash_reference.regex' => 'GCash reference number must be exactly 9 digits.',
          ]);

          // Validate check-in date is not in the past
          $checkInDateTime = Carbon::createFromFormat('Y-m-d\TH:i', $validated['check_in']);
          if ($checkInDateTime < Carbon::now()->startOfMinute()) {
              return redirect()->back()->withErrors([
                  'check_in' => 'Check-in date must be today or in the future.'
              ])->withInput();
          }

          // Calculate total amount to validate downpayment
          $roomType = RoomType::findOrFail($validated['room_type_id']);
          
          // Calculate nights: count calendar days (midnight to midnight)
          $checkIn = Carbon::parse($validated['check_in']);
          $checkOut = Carbon::parse($validated['check_out']);
          
          // Get the difference in calendar days (use startOfDay to count full days)
          $checkInDate = $checkIn->copy()->startOfDay();
          $checkOutDate = $checkOut->copy()->startOfDay();
          $daysDifference = abs($checkOutDate->diffInDays($checkInDate));
          $nights = max(1, (int)$daysDifference);
          \Log::info('Night calculation:', [
              'check_in' => $checkIn->format('Y-m-d H:i:s'),
              'check_out' => $checkOut->format('Y-m-d H:i:s'),
              'days_difference' => $daysDifference,
              'nights' => $nights,
          ]);
          
          $roomRate = $roomType->price_per_night * $nights;
          \Log::info('ROOM RATE CALCULATED:', ['pricePerNight' => $roomType->price_per_night, 'nights' => $nights, 'roomRate' => $roomRate]);
          $extraPersons = max(0, $validated['number_of_guests'] - $roomType->capacity);
          $extraPersonCharge = $extraPersons * $roomType->extra_person_rate * $nights;
          
          $totalAmount = $roomRate + $extraPersonCharge;

          // Validate downpayment doesn't exceed total amount
          if ($validated['downpayment'] > $totalAmount) {
              return redirect()->back()->withErrors([
                  'downpayment' => "Down payment cannot exceed total amount (₱" . number_format($totalAmount, 2) . ")."
              ])->withInput();
          }

        $room = Room::findOrFail($validated['room_id']);

        $reservation = Reservation::create([
            'reservation_code' => 'RES-' . Str::upper(Str::random(8)),
            'guest_first_name' => $validated['guest_first_name'],
            'guest_last_name' => $validated['guest_last_name'],
            'guest_phone' => $validated['guest_phone'],
            'room_id' => $validated['room_id'],
            'check_in' => $validated['check_in'],
            'check_out' => $validated['check_out'],
            'number_of_guests' => $validated['number_of_guests'],
            'extra_persons' => $extraPersons,
            'room_rate' => $roomRate,
            'extra_person_charge' => $extraPersonCharge,
            'total_amount' => $totalAmount,
            'downpayment' => $validated['downpayment'],
            'remaining_balance' => $totalAmount - $validated['downpayment'],
            'payment_method' => $validated['payment_method'],
            'gcash_reference' => $validated['gcash_reference'],
            'status' => 'reserved',
            'notes' => $validated['notes'],
        ]);

        // Update room status
        $room->update(['status' => 'reserved']);

        // Create financial record for room booking
        FinancialRecord::create([
            'type' => 'income',
            'category' => 'room_booking',
            'amount' => $totalAmount,
            'description' => 'Room booking: ' . $reservation->reservation_code . ' (' . $nights . ' night(s))',
            'reservation_id' => $reservation->id,
            'record_date' => now()->toDateString(),
        ]);

        // Log activity
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'create',
            'module' => 'reservations',
            'description' => 'Created reservation ' . $reservation->reservation_code,
            'ip_address' => request()->ip(),
        ]);

        return redirect()->route('reservations.index')->with('success', 'Reservation created successfully!');
    }

    public function show(Reservation $reservation): View
    {
        // Eager load room, room type, add-ons, and dining orders to avoid N+1 queries
        $reservation->load('room.roomType', 'addOns', 'diningOrders');
        
        // Get all active add-ons for the form
        $availableAddOns = \App\Models\AddOn::where('is_active', true)->get();
        
        return view('reservations.show', compact('reservation', 'availableAddOns'));
    }

    public function edit(Reservation $reservation): View
    {
        $roomTypes = RoomType::where('status', 'active')->get();
        return view('reservations.edit', compact('reservation', 'roomTypes'));
    }

    public function update(Request $request, Reservation $reservation): RedirectResponse
    {
        $validated = $request->validate([
            'guest_first_name' => 'required|string',
            'guest_last_name' => 'required|string',
            'guest_phone' => 'required|regex:/^09\d{9}$/',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'number_of_guests' => 'required|integer|min:1',
            'status' => 'required|in:reserved,checked_in,checked_out,cancelled',
            'notes' => 'nullable|string',
        ]);

        // Validate check-in date is not in the past (only for reserved status)
        if ($validated['status'] === 'reserved') {
            $checkInDateTime = Carbon::parse($validated['check_in']);
            if ($checkInDateTime < Carbon::now()->startOfDay()) {
                return redirect()->back()->withErrors([
                    'check_in' => 'Check-in date must be today or in the future.'
                ])->withInput();
            }
        }

        $reservation->update($validated);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'update',
            'module' => 'reservations',
            'description' => 'Updated reservation ' . $reservation->reservation_code,
            'ip_address' => request()->ip(),
        ]);

        return redirect()->route('reservations.show', $reservation)->with('success', 'Reservation updated successfully!');
    }

    public function destroy(Reservation $reservation): RedirectResponse
    {
        $reservation->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete',
            'module' => 'reservations',
            'description' => 'Deleted reservation ' . $reservation->reservation_code,
            'ip_address' => request()->ip(),
        ]);

        return redirect()->route('reservations.index')->with('success', 'Reservation deleted successfully!');
    }

    public function checkIn(Reservation $reservation): RedirectResponse
    {
        $reservation->update(['status' => 'checked_in']);
        $reservation->room->update(['status' => 'occupied']);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'check_in',
            'module' => 'reservations',
            'description' => 'Guest checked in: ' . $reservation->guest_first_name . ' ' . $reservation->guest_last_name,
            'ip_address' => request()->ip(),
        ]);

        return redirect()->route('reservations.index')->with('success', 'Guest checked in successfully!');
    }

    public function addPayment(Request $request, Reservation $reservation): RedirectResponse
    {
         // Calculate total balance including unpaid dining charges
         $diningTotal = 0;
         $unpaidDiningOrders = [];
         foreach ($reservation->diningOrders as $order) {
             if (!$order->is_paid && in_array($order->status, ['delivered', 'pending'])) {
                 $diningTotal += $order->total_amount;
                 $unpaidDiningOrders[] = $order;
             }
         }
         $totalBalance = $reservation->remaining_balance + $diningTotal;

         $validated = $request->validate([
             'payment_amount' => 'required|numeric|min:0.01|max:' . $totalBalance,
             'payment_method' => 'required|in:cash,gcash',
             'balance_gcash_reference' => 'nullable|string|required_if:payment_method,gcash|regex:/^\d{9}$/',
         ], [
             'payment_amount.max' => 'Payment amount cannot exceed total balance of ₱' . number_format($totalBalance, 2),
             'balance_gcash_reference.required_if' => 'GCash reference number is required when payment method is GCash.',
             'balance_gcash_reference.regex' => 'GCash reference number must be exactly 9 digits.',
         ]);

         // Allocate payment to room first, then dining
         $paymentAmount = (float) $validated['payment_amount'];
         $roomPayment = min($paymentAmount, $reservation->remaining_balance);
         $diningPayment = $paymentAmount - $roomPayment;
         
         $newRemaining = max(0, $reservation->remaining_balance - $roomPayment);
         
         // Update reservation balance (DO NOT modify downpayment - it's the initial payment only)
         DB::update(
             'UPDATE reservations SET remaining_balance = ?, updated_at = ? WHERE id = ?',
             [$newRemaining, now(), $reservation->id]
         );

         // Mark dining orders as paid if payment covers them
         if ($diningPayment > 0) {
            $remainingDiningPayment = $diningPayment;
            foreach ($unpaidDiningOrders as $order) {
                if ($remainingDiningPayment >= $order->total_amount) {
                    DB::update(
                        'UPDATE dining_orders SET is_paid = true, updated_at = ? WHERE id = ?',
                        [now(), $order->id]
                    );
                    $remainingDiningPayment -= $order->total_amount;
                } else if ($remainingDiningPayment > 0) {
                    // Partial payment for this order
                    DB::update(
                        'UPDATE dining_orders SET is_paid = true, updated_at = ? WHERE id = ?',
                        [now(), $order->id]
                    );
                    $remainingDiningPayment = 0;
                }
            }
         }

         // Log activity
         $methodText = $validated['payment_method'] === 'gcash' 
             ? 'GCash (Ref: ' . $validated['balance_gcash_reference'] . ')' 
             : 'Cash';
         
         ActivityLog::create([
             'user_id' => auth()->id(),
             'action' => 'payment',
             'module' => 'reservations',
             'description' => 'Added payment of ₱' . number_format($paymentAmount, 2) . ' via ' . $methodText . ' for reservation ' . $reservation->reservation_code,
             'ip_address' => request()->ip(),
         ]);

         // Fetch fresh instance from DB with relationships
         $updated = Reservation::with('room.roomType', 'addOns', 'diningOrders')->find($reservation->id);

         return redirect()->route('reservations.show', $updated)->with('success', 'Payment of ₱' . number_format($paymentAmount, 2) . ' has been added successfully!');
    }

    public function checkOut(Reservation $reservation): RedirectResponse
    {
        // Calculate total balance including unpaid dining charges
        $diningTotal = 0;
        foreach ($reservation->diningOrders as $order) {
            if (!$order->is_paid && in_array($order->status, ['delivered', 'pending'])) {
                $diningTotal += $order->total_amount;
            }
        }
        $totalBalance = $reservation->remaining_balance + $diningTotal;
        
        // Check if reservation is fully paid
        if ($totalBalance > 0) {
            return redirect()->route('reservations.index')->with('error', 'Guest cannot check out with outstanding balance of ₱' . number_format($totalBalance, 2) . '. Please collect payment first.');
        }

        $reservation->update(['status' => 'checked_out']);
        // Automatically set room status to cleaning after checkout
        $reservation->room->update(['status' => 'cleaning']);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'check_out',
            'module' => 'reservations',
            'description' => 'Guest checked out: ' . $reservation->guest_first_name . ' ' . $reservation->guest_last_name,
            'ip_address' => request()->ip(),
        ]);

        return redirect()->route('reservations.index')->with('success', 'Guest checked out successfully! Room marked for cleaning.');
    }

    public function restore($reservationId): RedirectResponse
    {
        $reservation = Reservation::findOrFail($reservationId);

        // Find and delete the archive record
        Archive::where('reservation_id', $reservation->id)->delete();

        // Update reservation status back to checked_out
        $reservation->update(['status' => 'checked_out']);

        // Log the activity
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'restore',
            'module' => 'reservations',
            'description' => 'Restored reservation: ' . $reservation->guest_first_name . ' ' . $reservation->guest_last_name,
            'ip_address' => request()->ip(),
        ]);

        return back()->with('success', 'Reservation restored successfully!');
    }

    public function extendStay(Request $request, Reservation $reservation): RedirectResponse
    {
        // Only allow for checked-in guests
        if ($reservation->status !== 'checked_in') {
            return back()->with('error', 'Only checked-in guests can extend their stay.');
        }

        $validated = $request->validate([
            'new_checkout' => 'required|date_format:Y-m-d\TH:i',
        ]);

        // Verify new checkout is actually after current checkout
        $newCheckOutDate = Carbon::createFromFormat('Y-m-d\TH:i', $validated['new_checkout']);
        if (!$newCheckOutDate->isAfter($reservation->check_out)) {
            return back()->withErrors(['new_checkout' => 'New checkout date must be after current checkout date.']);
        }

        $oldCheckOut = $reservation->check_out;
         $newCheckOut = $newCheckOutDate;

        // Calculate original nights (calendar days)
        $originalCheckInDate = $reservation->check_in->copy()->startOfDay();
        $originalCheckOutDate = $reservation->check_out->copy()->startOfDay();
        $originalNights = max(1, (int)abs($originalCheckOutDate->diffInDays($originalCheckInDate)));
        
        // Calculate new nights (calendar days)
        $newCheckInDate = $reservation->check_in->copy()->startOfDay();
        $newCheckOutDateStart = $newCheckOut->copy()->startOfDay();
        $newNights = max(1, (int)abs($newCheckOutDateStart->diffInDays($newCheckInDate)));
        
        // Calculate additional nights
        $additionalNights = $newNights - $originalNights;
        
        if ($additionalNights <= 0) {
            return back()->with('error', 'New checkout date must be after current checkout date.');
        }

        // Get per-night rate
        $perNight = $reservation->room->roomType->price_per_night;
        $additionalCost = $perNight * $additionalNights;

        // Update reservation
        $reservation->update([
            'check_out' => $newCheckOut,
            'total_amount' => $reservation->total_amount + $additionalCost,
            'remaining_balance' => $reservation->remaining_balance + $additionalCost,
        ]);

        // Create financial record
        try {
            FinancialRecord::create([
                'type' => 'income',
                'category' => 'extension',
                'amount' => $additionalCost,
                'description' => 'Stay extension: ' . $reservation->reservation_code . ' (' . $additionalNights . ' additional night(s))',
                'reservation_id' => $reservation->id,
                'record_date' => now()->toDateString(),
            ]);
        } catch (\Exception $e) {
            \Log::error('Financial record creation failed: ' . $e->getMessage());
        }

        // Log activity
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'update',
            'module' => 'reservations',
            'description' => 'Extended stay for ' . $reservation->reservation_code . ' by ' . $additionalNights . ' night(s) (₱' . number_format($additionalCost, 2) . ')',
            'ip_address' => request()->ip(),
        ]);

        return back()->with('success', 'Stay extended successfully! Additional cost: ₱' . number_format($additionalCost, 2));
    }

    public function earlyCheckout(Request $request, Reservation $reservation): RedirectResponse
    {
        // Only allow for checked-in guests
        if ($reservation->status !== 'checked_in') {
            return back()->with('error', 'Only checked-in guests can do early checkout.');
        }

        // Check if guest has paid in full (no outstanding balance for room)
        if ($reservation->remaining_balance > 0) {
            return back()->with('error', 'Guest has outstanding room balance of ₱' . number_format($reservation->remaining_balance, 2) . '. Please collect full payment before processing early checkout.');
        }

        // Also check dining orders
        $diningTotal = 0;
        foreach ($reservation->diningOrders as $order) {
            if (!$order->is_paid && in_array($order->status, ['delivered', 'pending'])) {
                $diningTotal += $order->total_amount;
            }
        }
        if ($diningTotal > 0) {
            return back()->with('error', 'Guest has unpaid dining charges of ₱' . number_format($diningTotal, 2) . '. Please collect full payment before processing early checkout.');
        }

        $validated = $request->validate([
            'early_checkout' => 'required|date_format:Y-m-d\TH:i',
        ]);

        // Verify early checkout is before original checkout but after check-in
        $earlyCheckOutDate = Carbon::createFromFormat('Y-m-d\TH:i', $validated['early_checkout']);
        if ($earlyCheckOutDate->isBefore($reservation->check_in)) {
            return back()->withErrors(['early_checkout' => 'Early checkout date must be after check-in date.']);
        }

        if (!$earlyCheckOutDate->isBefore($reservation->check_out)) {
            return back()->withErrors(['early_checkout' => 'Early checkout date must be before original checkout date.']);
        }

        // Calculate original nights (count calendar days from check-in date to check-out date)
        $checkInDate = $reservation->check_in->copy()->startOfDay();
        $checkOutDate = $reservation->check_out->copy()->startOfDay();
        $originalNights = max(1, (int)abs($checkOutDate->diffInDays($checkInDate)));
        
        // Calculate actual nights stayed (count calendar days from check-in date to early checkout date)
        $earlyCheckInDate = $reservation->check_in->copy()->startOfDay();
        $earlyCheckOutDateStart = $earlyCheckOutDate->copy()->startOfDay();
        $actualNights = max(1, (int)abs($earlyCheckOutDateStart->diffInDays($earlyCheckInDate)));
        
        // Get per-night rate
        $perNight = $reservation->room->roomType->price_per_night;
        $originalCost = $perNight * $originalNights;
        $actualCost = $perNight * $actualNights;
        $refund = $originalCost - $actualCost;

        // Update reservation
        $reservation->update([
            'check_out' => $earlyCheckOutDate,
            'total_amount' => $actualCost,
            'remaining_balance' => $reservation->remaining_balance - $refund,
        ]);

        // Create financial record for refund
        if ($refund > 0) {
            try {
                FinancialRecord::create([
                    'type' => 'expense',
                    'category' => 'early_checkout_refund',
                    'amount' => $refund,
                    'description' => 'Early checkout refund: ' . $reservation->reservation_code . ' (' . ($originalNights - $actualNights) . ' night(s) refunded)',
                    'reservation_id' => $reservation->id,
                    'record_date' => now()->toDateString(),
                ]);
            } catch (\Exception $e) {
                \Log::error('Financial record creation failed: ' . $e->getMessage());
            }
        }

        // Log activity
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'update',
            'module' => 'reservations',
            'description' => 'Early checkout for ' . $reservation->reservation_code . '. Refund: ₱' . number_format($refund, 2),
            'ip_address' => request()->ip(),
        ]);

        return back()->with('success', 'Early checkout processed successfully! Refund amount: ₱' . number_format($refund, 2));
    }

    public function changeRoom(Request $request, Reservation $reservation): RedirectResponse
    {
        // Only allow for checked-in guests
        if ($reservation->status !== 'checked_in') {
            return back()->with('error', 'Only checked-in guests can change rooms.');
        }

        $validated = $request->validate([
            'new_room_id' => 'required|exists:rooms,id',
        ]);

        $newRoom = Room::findOrFail($validated['new_room_id']);
        $oldRoom = $reservation->room;

        // Check if new room is available
        $isAvailable = !Reservation::where('room_id', $newRoom->id)
            ->where('status', '!=', 'checked_out')
            ->where('id', '!=', $reservation->id)
            ->where(function ($query) use ($reservation) {
                $query->whereBetween('check_in', [$reservation->check_in, $reservation->check_out])
                    ->orWhereBetween('check_out', [$reservation->check_in, $reservation->check_out]);
            })
            ->exists();

        if (!$isAvailable) {
            return back()->with('error', 'Selected room is not available for the reservation dates.');
        }

        // Check if room types are different and calculate price difference
        $oldRoomType = $oldRoom->roomType;
        $newRoomType = $newRoom->roomType;
        $priceDifference = 0;

        if ($oldRoomType->id !== $newRoomType->id) {
            $changeRoomCheckInDate = $reservation->check_in->copy()->startOfDay();
            $changeRoomCheckOutDate = $reservation->check_out->copy()->startOfDay();
            $nights = max(1, (int)abs($changeRoomCheckOutDate->diffInDays($changeRoomCheckInDate)));
            $pricePerNight = $newRoomType->price_per_night - $oldRoomType->price_per_night;
            $priceDifference = $pricePerNight * $nights;
        }

        // Update reservation
        $reservation->update([
            'room_id' => $newRoom->id,
            'total_amount' => $reservation->total_amount + $priceDifference,
            'remaining_balance' => $reservation->remaining_balance + $priceDifference,
        ]);

        // Update room statuses
        $oldRoom->update(['status' => 'available']);
        $newRoom->update(['status' => 'occupied']);

        // Create financial record if there's a price difference
        if ($priceDifference !== 0) {
            FinancialRecord::create([
                'type' => $priceDifference > 0 ? 'income' : 'expense',
                'category' => 'room_change',
                'amount' => abs($priceDifference),
                'description' => 'Room change: ' . $reservation->reservation_code . ' (from ' . $oldRoom->room_number . ' to ' . $newRoom->room_number . ')',
                'reservation_id' => $reservation->id,
                'record_date' => now()->toDateString(),
            ]);
        }

        // Log activity
        $message = 'Room changed for ' . $reservation->reservation_code . ' from Room ' . $oldRoom->room_number . ' to Room ' . $newRoom->room_number;
        if ($priceDifference !== 0) {
            $message .= ' (Adjustment: ₱' . number_format(abs($priceDifference), 2) . ')';
        }

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'update',
            'module' => 'reservations',
            'description' => $message,
            'ip_address' => request()->ip(),
        ]);

        return back()->with('success', 'Room changed successfully!' . ($priceDifference !== 0 ? ' Price adjustment: ₱' . number_format(abs($priceDifference), 2) : ''));
    }

    public function getReservationAddOns($reservationId)
    {
        $reservation = Reservation::find($reservationId);
        
        if (!$reservation) {
            return response()->json(['addOns' => []]);
        }

        $addOns = $reservation->addOns()->get()->map(function ($addon) {
            return [
                'id' => $addon->id,
                'name' => $addon->name,
                'icon' => $addon->icon,
                'category' => $addon->category,
                'quantity' => $addon->pivot->quantity,
                'pivot_price' => $addon->pivot->price,
            ];
        });

        return response()->json(['addOns' => $addOns]);
    }

    public function addAddOns(Request $request, Reservation $reservation): RedirectResponse
    {
        $request->validate([
            'addon_id' => 'required|exists:add_ons,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $addOn = \App\Models\AddOn::find($request->addon_id);
        
        // Check if the add-on is already attached
        if ($reservation->addOns()->where('add_ons.id', $request->addon_id)->exists()) {
            return back()->with('error', 'This add-on is already selected for this reservation.');
        }

        // Calculate add-on cost
        $addOnCost = $addOn->price * $request->quantity;

        // Attach the add-on with quantity and price
        $reservation->addOns()->attach($request->addon_id, [
            'quantity' => $request->quantity,
            'price' => $addOn->price,
        ]);

        // Refresh the relationship to get updated data
        $reservation->load('addOns');

        // Recalculate total amount
        $addOnsTotal = 0;
        foreach ($reservation->addOns as $addon) {
            $addOnsTotal += $addon->pivot->quantity * $addon->pivot->price;
        }
        $newTotal = $reservation->room_rate + $reservation->extra_person_charge + $addOnsTotal;
        $newBalance = $reservation->remaining_balance + $addOnCost;
        
        $reservation->update([
            'total_amount' => $newTotal,
            'remaining_balance' => $newBalance,
        ]);

        // Log activity
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'update',
            'module' => 'reservations',
            'description' => 'Added add-on to reservation: ' . $addOn->name . ' (₱' . number_format($addOnCost, 2) . ')',
            'ip_address' => request()->ip(),
        ]);

        return back()->with('success', 'Add-on added successfully! Total amount and balance updated.');
    }

    public function removeAddOn(Request $request, Reservation $reservation, $addonId): RedirectResponse
    {
        // Get the add-on before detaching to calculate cost
        $addOn = $reservation->addOns()->find($addonId);
        $removedCost = 0;
        if ($addOn) {
            $removedCost = $addOn->pivot->quantity * $addOn->pivot->price;
        }

        // Detach the add-on
        $reservation->addOns()->detach($addonId);

        // Refresh the relationship
        $reservation->load('addOns');

        // Recalculate total amount
        $addOnsTotal = 0;
        foreach ($reservation->addOns as $addon) {
            $addOnsTotal += $addon->pivot->quantity * $addon->pivot->price;
        }
        $newTotal = $reservation->room_rate + $reservation->extra_person_charge + $addOnsTotal;
        $newBalance = max(0, $reservation->remaining_balance - $removedCost);
        
        $reservation->update([
            'total_amount' => $newTotal,
            'remaining_balance' => $newBalance,
        ]);

        // Log activity
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'update',
            'module' => 'reservations',
            'description' => 'Removed add-on from reservation: ' . ($addOn ? $addOn->name . ' (₱' . number_format($removedCost, 2) . ')' : 'Unknown'),
            'ip_address' => request()->ip(),
        ]);

        return back()->with('success', 'Add-on removed successfully! Total amount and balance updated.');
    }
}
