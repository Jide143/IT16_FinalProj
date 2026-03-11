# Guest Features - Extend Stay & Room Change

## Overview
Two new features for checked-in guests to enhance flexibility during their stay:

1. **Extend Stay** - Guests can extend their checkout date
2. **Change Room** - Guests can transfer to a different room

---

## 1. Extend Stay Feature

### How It Works
- Only available for **checked-in guests** (status = `checked_in`)
- Guest specifies new checkout date/time (must be after current checkout)
- System automatically calculates:
  - Additional nights (rounded up)
  - Additional cost based on per-night rate
  - Updates total amount and remaining balance

### Example Calculation:
**Current Stay:**
- Check-in: Dec 17, 2025 12:23 AM
- Check-out: Dec 18, 2025 12:00 PM (1 night)
- Rate: ₱3,500/night

**Guest extends to:**
- New Check-out: Dec 19, 2025 2:00 PM (2 more nights)
- Additional cost: ₱3,500 × 2 = ₱7,000
- New total: ₱3,500 + ₱7,000 = ₱10,500

### Implementation

**Controller:** `ReservationController.php`
```php
public function extendStay(Request $request, Reservation $reservation)
```

**Route:** `POST /reservations/{reservation}/extend-stay`

**Features:**
- ✅ Validates new checkout is after current checkout
- ✅ Recalculates nights correctly with `max(1, ceil())`
- ✅ Calculates additional cost
- ✅ Creates financial record for accounting
- ✅ Logs activity with details
- ✅ Updates total amount and remaining balance

---

## 2. Change Room Feature

### How It Works
- Only available for **checked-in guests**
- Guest selects from available rooms
- System checks:
  - Room is available for the entire stay period
  - Calculates price difference (if room types differ)
  - Applies charge/refund if applicable

### Example Scenarios:

**Scenario A: Upgrade to Premium Room**
- Current Room: Standard (₱3,500/night)
- New Room: Premium (₱5,000/night)
- Nights: 2
- Price Difference: (₱5,000 - ₱3,500) × 2 = ₱3,000 (charge)
- New Total: ₱7,000 + ₱3,000 = ₱10,000

**Scenario B: Downgrade to Budget Room**
- Current Room: Premium (₱5,000/night)
- New Room: Standard (₱3,500/night)
- Nights: 2
- Price Difference: (₱3,500 - ₱5,000) × 2 = -₱3,000 (refund)
- New Total: ₱10,000 - ₱3,000 = ₱7,000

**Scenario C: Change to Same Room Type**
- Current Room: Standard (₱3,500/night)
- New Room: Different Standard (₱3,500/night)
- Price Difference: ₱0
- No charge/refund

### Implementation

**Controller:** `ReservationController.php`
```php
public function changeRoom(Request $request, Reservation $reservation)
```

**Route:** `POST /reservations/{reservation}/change-room`

**Features:**
- ✅ Shows only available rooms (or current room)
- ✅ Checks room availability for entire stay period
- ✅ Calculates price difference if room types differ
- ✅ Updates room statuses (old = available, new = occupied)
- ✅ Creates financial record for price adjustments
- ✅ Logs activity with room numbers and adjustment amount

---

## Database Impact

**No new tables required** - Uses existing tables:
- `reservations` - Updated check_out, total_amount, remaining_balance
- `rooms` - Updated status
- `financial_records` - New entries for cost tracking
- `activity_logs` - New entries for audit trail

---

## UI Components

### Extend Stay Button
- 🟣 Purple button with calendar icon
- Only shows for checked-in guests
- Opens modal with date/time picker
- Min date is current checkout date

### Change Room Button
- 🟠 Orange button with door icon
- Only shows for checked-in guests
- Opens modal with room selector
- Shows room numbers, types, and prices

---

## Validation Rules

### Extend Stay
- New checkout must be AFTER current checkout ✓
- Must be valid date/time format ✓
- Additional nights must be > 0 ✓

### Change Room
- New room must exist ✓
- New room must be available during stay ✓
- Cannot select unavailable rooms ✗

---

## Financial Tracking

### Extend Stay Creates:
- **Type:** Income
- **Category:** `stay_extension`
- **Amount:** Additional cost
- **Description:** "Stay extension: RES-ABC123 (2 additional nights)"

### Change Room Creates (if price difference):
- **Type:** Income (if upgrade) / Expense (if downgrade)
- **Category:** `room_change`
- **Amount:** Price difference
- **Description:** "Room change: RES-ABC123 (from Room 101 to Room 201)"

---

## Activity Logging

Both features create activity log entries with:
- User who performed action
- Action type (update)
- Detailed description
- IP address for audit trail
- Timestamp

Example:
```
"Extended stay for RES-AC6TUF1B by 2 nights (₱7,000.00)"
"Room changed for RES-AC6TUF1B from Room 301 to Room 302 (Adjustment: ₱1,500.00)"
```

---

## Guest Experience Flow

### Extend Stay:
1. Guest (checked-in) clicks "Extend Stay" button
2. Modal shows current checkout date
3. Guest selects new checkout date/time
4. System calculates additional cost
5. Guest confirms
6. Remaining balance updated
7. Success message shows additional cost

### Change Room:
1. Guest (checked-in) clicks "Change Room" button
2. Modal shows current room and available options
3. Guest selects new room
4. System checks availability
5. System calculates price difference
6. Guest confirms
7. Rooms updated, balance adjusted
8. Success message shows result (or no adjustment if same type)

---

## Error Handling

**Extend Stay Errors:**
- ❌ Guest not checked in → "Only checked-in guests can extend their stay"
- ❌ Date not after checkout → "New checkout date must be after current checkout date"
- ❌ Invalid date format → Validation error

**Change Room Errors:**
- ❌ Guest not checked in → "Only checked-in guests can change rooms"
- ❌ Room not available → "Selected room is not available for the reservation dates"
- ❌ Room doesn't exist → Validation error

---

## Technical Specifications

### Routes Added
```
POST /reservations/{reservation}/extend-stay
POST /reservations/{reservation}/change-room
```

### Methods Added
- `ReservationController.extendStay()`
- `ReservationController.changeRoom()`

### Views Modified
- `resources/views/reservations/show.blade.php` - Added buttons and modals

### No Database Migrations Needed
- Uses existing columns
- Dynamic calculation based on dates/rates

---

## Testing Checklist

- [ ] Extend stay calculates correct additional nights
- [ ] Extend stay updates total_amount and remaining_balance
- [ ] Financial record created for stay extension
- [ ] Change room shows only available rooms
- [ ] Change room checks date conflicts properly
- [ ] Price difference calculated correctly for upgrades
- [ ] Price difference calculated correctly for downgrades
- [ ] Room status updated correctly
- [ ] Activity logs record both features
- [ ] Error messages display correctly
- [ ] Buttons only show for checked-in guests
- [ ] Modals open/close smoothly

---

## Future Enhancements

Potential additions:
1. **Early Checkout Option** - Guest can shorten stay for refund
2. **Room Swap Restrictions** - Define which rooms can be changed to
3. **Extension Limits** - Max extensions per guest
4. **Special Rates** - Apply discounts for extended stays
5. **Notification** - Email guest about extension/change confirmation
