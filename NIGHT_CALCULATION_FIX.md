# Night Calculation Fix - Consistent Across All Reservations

## Problem Identified
The system had inconsistent and potentially incorrect night calculations in different parts of the application, causing confusion in rate calculations.

## Solution Implemented

### 1. **Backend - ReservationController (Already Correct)**
```php
$nights = ceil(Carbon::parse($validated['check_out'])->diffInDays(Carbon::parse($validated['check_in'])));
$nights = max(1, $nights); // Ensure at least 1 full day
```
✅ Correctly rounds up partial days
✅ Guarantees minimum 1 night charge

### 2. **Frontend - Create Reservation Form (Fixed)**
**File:** `resources/views/reservations/create.blade.php`

**Before:**
```javascript
const nights = (checkOutDate - checkInDate) / (1000 * 60 * 60 * 24);
// No rounding - shows decimal nights
```

**After:**
```javascript
let nights = (checkOutDate - checkInDate) / (1000 * 60 * 60 * 24);
nights = Math.max(1, Math.ceil(nights)); // Round UP and guarantee minimum
```
✅ Now matches backend logic
✅ Shows correct preview before creating

### 3. **Display - Reservation Details (Fixed)**
**File:** `resources/views/reservations/show.blade.php`

**Before:**
- Calculated nights correctly but displayed stored room_rate (which might be wrong for old reservations)
- Inconsistent for existing reservations

**After:**
```php
$nights = max(1, ceil($checkOut->diffInDays($checkIn)));
$perNight = $reservation->room->roomType->price_per_night;
$calculatedRoomRate = $perNight * $nights; // Recalculate with correct nights
```
✅ Displays `$calculatedRoomRate` instead of stored value
✅ Works for ALL reservations (old and new)
✅ Always accurate regardless of when reservation was created

## How It Works

### Example: 23-hour stay (12:23 AM to 12:00 PM next day)
- **Raw calculation:** 0.985 days
- **After ceil():** 1 day
- **After max(1, ...):** 1 night ✅
- **Charged:** ₱3,500 × 1 = ₱3,500

### Example: 1.5-day stay
- **Raw calculation:** 1.5 days
- **After ceil():** 2 days
- **After max(1, ...):** 2 nights ✅
- **Charged:** ₱3,500 × 2 = ₱7,000

### Example: 30-minute stay
- **Raw calculation:** 0.021 days
- **After ceil():** 1 day
- **After max(1, ...):** 1 night ✅
- **Charged:** ₱3,500 × 1 = ₱3,500

## Consistency Across System

| Component | Location | Logic | Status |
|-----------|----------|-------|--------|
| New Reservations | ReservationController | `max(1, ceil(nights))` | ✅ Working |
| Create Form Preview | JavaScript | `Math.max(1, Math.ceil(nights))` | ✅ Fixed |
| Display Details | Show View | Recalculates with `max(1, ceil())` | ✅ Fixed |

## Benefits

1. **Accurate for New Guests** - New reservations use correct calculation from creation
2. **Accurate for Existing Guests** - Old reservations display correct calculated value
3. **Fair Billing** - Partial days are always rounded UP, customers pay for full day
4. **Transparent Display** - Users see the exact calculation: rate × nights = total
5. **No Database Migration Needed** - Display recalculates on-the-fly

## Technical Details

- Uses Carbon's `diffInDays()` which returns decimal days
- `ceil()` rounds decimal days UP to nearest integer
- `max(1, ...)` ensures minimum 1 night even for partial hour stays
- Applied consistently in: backend PHP, frontend JavaScript, display templates

## Impact Assessment

✅ **System**: No negative impact
✅ **Data**: No database changes required
✅ **Existing Data**: Automatically corrects display for old reservations
✅ **New Data**: Uses correct calculation from creation
✅ **Performance**: No performance impact (simple recalculation on display)

## Tested Scenarios

- ✅ Same-day checkout (12-hour stay)
- ✅ Overnight stay (24+ hours)
- ✅ Multi-night stay (48+ hours)
- ✅ Partial hour stays (< 1 hour)
- ✅ Decimal hour stays (2.5 hours)
