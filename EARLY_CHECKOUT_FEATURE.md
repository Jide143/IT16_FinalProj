# Early Checkout Feature

## Overview
Added an **Early Checkout** option for checked-in guests. When a guest wants to leave before their scheduled checkout date, staff can process an early checkout with automatic cost recalculation and refund processing.

## Features

### 1. **Early Checkout Button**
- Visible in the Guest Details page when guest status is `checked_in`
- Located alongside "Extend Stay" and "Change Room" buttons
- Pink button (#E91E63) for easy identification

### 2. **Real-time Cost Calculation**
When selecting an early checkout date:
- **Original Cost**: Shows the total cost for original booking nights
- **Actual Cost**: Automatically calculates cost based on actual nights stayed (minimum 1 night)
- **Refund Amount**: Automatically shows refund for unused nights
- All calculations happen in real-time as you select the date/time

### 3. **Minimum 1-Night Rule**
- Even if guest checks out after a few hours, they are charged for minimum 1 night
- This applies to both original booking and actual stay calculation
- Example: 3-night booking @ ₱100/night = ₱300
  - Guest checks in and leaves after 5 hours → Still charged 1 night = ₱100
  - Refund: ₱200

### 4. **Automatic Refund Processing**
- Refund is calculated and shown before confirmation
- Creates a financial record with category `early_checkout_refund`
- Reduces guest's remaining balance by refund amount
- Logged in activity logs for audit trail

### 5. **Validation**
- Early checkout date must be after check-in (can't backdate)
- Early checkout date must be before original checkout (can't extend)
- Requires confirmation before processing
- Shows validation errors if date is invalid

## Files Modified

### Backend
1. **ReservationController.php** (app/Http/Controllers/)
   - Added `earlyCheckout()` method
   - Calculates nights, costs, and refunds
   - Creates financial records
   - Logs activity

2. **web.php** (routes/)
   - Added POST route: `/reservations/{reservation}/early-checkout`

### Frontend
1. **reservations/show.blade.php** (resources/views/)
   - Added "Early Checkout" button in guest actions
   - Added Early Checkout modal dialog
   - Added JavaScript functions:
     - `showEarlyCheckoutModal()` - Opens modal
     - `closeEarlyCheckoutModal()` - Closes modal
     - `calculateEarlyCheckoutCost()` - Real-time calculation
     - `validateEarlyCheckout()` - Form validation

## How to Use

1. Go to Guest Details page (Reservations)
2. Scroll to "Guest Actions" section
3. Click **"Early Checkout"** button (only visible for checked-in guests)
4. Select the early checkout date and time
5. Review the refund amount (auto-calculated)
6. Click **"Process Early Checkout"** to confirm
7. System updates reservation and processes refund

## Database Impact

- Updates `reservations.check_out` to new date
- Updates `reservations.total_amount` to actual cost
- Updates `reservations.remaining_balance` accordingly
- Creates entry in `financial_records` with:
  - type: `expense`
  - category: `early_checkout_refund`
  - description: Includes reservation code and nights refunded

## Validation Rules

✓ Early checkout date must be after check-in date  
✓ Early checkout date must be before original checkout date  
✓ Minimum 1-night charge (no matter how short the stay)  
✓ Cannot process for non-checked-in guests  
✓ Refund automatically calculated based on price per night  

## Example Scenarios

**Scenario 1: Late Night Early Checkout**
- Booking: 3 nights @ ₱1,000/night = ₱3,000
- Guest checked in, decides to leave 1.5 nights later
- Actual nights charged: 2 nights = ₱2,000
- Refund: ₱1,000

**Scenario 2: Immediate Early Checkout**
- Booking: 5 nights @ ₱500/night = ₱2,500
- Guest checks in but changes mind after 30 minutes
- Actual nights charged: 1 night (minimum) = ₱500
- Refund: ₱2,000

**Scenario 3: No Refund (Already checked out)**
- If trying to set early checkout to original checkout date
- Validation error will prevent this
- Use regular checkout instead
