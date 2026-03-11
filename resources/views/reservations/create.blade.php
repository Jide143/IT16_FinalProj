@extends('layout')

@section('title', 'Create Reservation')
@section('page-title', 'New Reservation')

@section('content')
    <style>
        .section-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 3px solid var(--ocean-blue);
        }

        .section-header i {
            font-size: 24px;
            color: var(--ocean-blue);
        }

        .section-header h2 {
            font-size: 18px;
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
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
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

        .pricing-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .pricing-card {
            background: linear-gradient(135deg, #E3F2FD 0%, #F3E5F5 100%);
            border-radius: 12px;
            padding: 20px;
            border-left: 5px solid var(--ocean-blue);
            box-shadow: 0 2px 8px rgba(14, 107, 168, 0.1);
            text-align: center;
        }

        .pricing-card.green {
            background: linear-gradient(135deg, #E8F5E9 0%, #F1F8E9 100%);
            border-left-color: var(--aqua-green);
        }

        .pricing-label {
            font-size: 12px;
            color: #666;
            text-transform: uppercase;
            font-weight: 700;
            margin-bottom: 8px;
            letter-spacing: 0.5px;
        }

        .pricing-value {
            font-size: 28px;
            font-weight: 800;
            color: var(--ocean-blue);
        }

        .pricing-card.green .pricing-value {
            color: var(--aqua-green);
        }

        .summary-box {
            background: linear-gradient(135deg, #FFF3E0 0%, #FFE0B2 100%);
            border-radius: 12px;
            padding: 20px;
            border-left: 5px solid #F39C12;
            margin-bottom: 20px;
        }

        .summary-box p {
            margin: 0;
            color: #E65100;
            font-weight: 700;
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
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-submit.secondary:hover {
            background: #E0E0E0;
        }

        .section-header-toggle {
            cursor: pointer;
            user-select: none;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex: 1;
        }

        .section-header-left {
            display: flex;
            align-items: center;
            gap: 10px;
            flex: 1;
        }

        .toggle-icon {
            font-size: 18px;
            transition: transform 0.3s ease;
            color: var(--ocean-blue);
        }

        .toggle-icon.collapsed {
            transform: rotate(-90deg);
        }

        .add-ons-section .add-ons-grid,
        .add-ons-section #selectedAddOns {
            max-height: 1000px;
            overflow: hidden;
            transition: max-height 0.3s ease, opacity 0.3s ease;
            opacity: 1;
        }

        .add-ons-section.collapsed .add-ons-grid,
        .add-ons-section.collapsed #selectedAddOns {
            max-height: 0;
            opacity: 0;
            pointer-events: none;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }

            .pricing-cards {
                grid-template-columns: 1fr;
            }

            .button-group {
                flex-direction: column;
            }
        }
    </style>

    <div style="max-width: 900px; margin: 0 auto;">
        <form action="{{ route('reservations.store') }}" method="POST">
            @csrf

            <!-- Guest Information Section -->
            <div class="form-section">
                <div class="section-header">
                    <i class="fas fa-user"></i>
                    <h2>Guest Information</h2>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="guest_first_name">
                            First Name <span class="required-asterisk">*</span>
                        </label>
                        <input type="text" id="guest_first_name" name="guest_first_name" placeholder="Enter first name" required value="{{ old('guest_first_name') }}">
                        @error('guest_first_name')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="guest_last_name">
                            Last Name <span class="required-asterisk">*</span>
                        </label>
                        <input type="text" id="guest_last_name" name="guest_last_name" placeholder="Enter last name" required value="{{ old('guest_last_name') }}">
                        @error('guest_last_name')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="guest_phone">
                            Phone Number <span class="required-asterisk">*</span>
                        </label>
                        <input type="text" id="guest_phone" name="guest_phone" placeholder="09XXXXXXXXX" pattern="09\d{9}" required value="{{ old('guest_phone') }}">
                        <small style="color: #999; display: block; margin-top: 6px;">Format: 09XXXXXXXXX (11 digits)</small>
                        @error('guest_phone')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Room Selection Section -->
            <div class="form-section">
                <div class="section-header">
                    <i class="fas fa-door-open"></i>
                    <h2>Room Selection</h2>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="room_type_id">
                            Room Type <span class="required-asterisk">*</span>
                        </label>
                        <select id="room_type_id" name="room_type_id" onchange="updateAvailableRooms()" required>
                            <option value="">Select a Room Type</option>
                            @foreach($roomTypes as $type)
                                <option value="{{ $type->id }}" data-capacity="{{ $type->capacity }}" data-price="{{ $type->price_per_night }}" data-extra="{{ $type->extra_person_rate }}" {{ old('room_type_id') == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }} - ₱{{ number_format($type->price_per_night, 0) }}/night
                                </option>
                            @endforeach
                        </select>
                        @error('room_type_id')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="room_id">
                            Room Number <span class="required-asterisk">*</span>
                        </label>
                        <select id="room_id" name="room_id" required>
                            <option value="">Select a Room</option>
                        </select>
                        @error('room_id')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Stay Details Section -->
            <div class="form-section">
                <div class="section-header">
                    <i class="fas fa-calendar-alt"></i>
                    <h2>Stay Details</h2>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="check_in">
                            Check-in Date & Time <span class="required-asterisk">*</span>
                        </label>
                        <input type="datetime-local" id="check_in" name="check_in" onchange="calculateCharges()" required value="{{ old('check_in') }}">
                        @error('check_in')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="check_out">
                            Check-out Date & Time <span class="required-asterisk">*</span>
                        </label>
                        <input type="datetime-local" id="check_out" name="check_out" onchange="calculateCharges()" required value="{{ old('check_out') }}">
                        @error('check_out')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="number_of_guests">
                            Number of Guests <span class="required-asterisk">*</span>
                        </label>
                        <input type="number" id="number_of_guests" name="number_of_guests" min="1" placeholder="Enter number of guests" onchange="calculateCharges()" required value="{{ old('number_of_guests') }}">
                        @error('number_of_guests')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>



            <!-- Pricing & Payment Section -->
            <div class="form-section">
                <div class="section-header">
                    <i class="fas fa-money-bill"></i>
                    <h2>Pricing & Payment</h2>
                </div>

                <div class="pricing-cards">
                    <div class="pricing-card">
                        <div class="pricing-label">Room Rate</div>
                        <div class="pricing-value" id="room_rate_display">₱0.00</div>
                    </div>
                    <div class="pricing-card green">
                        <div class="pricing-label">Extra Person Charge</div>
                        <div class="pricing-value" id="extra_charge_display">₱0.00</div>
                    </div>
                    <div class="pricing-card green">
                        <div class="pricing-label">Total Amount</div>
                        <div class="pricing-value" id="total_amount_display">₱0.00</div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="payment_method">
                            Payment Method <span class="required-asterisk">*</span>
                        </label>
                        <select id="payment_method" name="payment_method" onchange="toggleGCash()" required>
                            <option value="cash" {{ old('payment_method') === 'cash' ? 'selected' : '' }}>Cash</option>
                            <option value="gcash" {{ old('payment_method') === 'gcash' ? 'selected' : '' }}>GCash</option>
                        </select>
                        @error('payment_method')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group" id="gcash_group" style="display: none;">
                         <label for="gcash_reference">GCash Reference <span id="gcash_required" class="required-asterisk" style="display: none;">*</span></label>
                         <input type="text" id="gcash_reference" name="gcash_reference" placeholder="Enter 9-digit GCash reference number" pattern="\d{9}" maxlength="9" inputmode="numeric" value="{{ old('gcash_reference') }}">
                         <span class="error-message" style="font-size: 12px;">Must be exactly 9 digits</span>
                         @error('gcash_reference')
                             <span class="error-message">{{ $message }}</span>
                         @enderror
                     </div>
                    <div class="form-group">
                         <label for="downpayment">
                             Down Payment <span class="required-asterisk">*</span>
                         </label>
                         <input type="number" id="downpayment" name="downpayment" step="0.01" min="500" placeholder="Enter down payment amount (minimum ₱500)" onchange="validateDownpayment()" required value="{{ old('downpayment') }}">
                         <span id="downpayment_error" class="error-message"></span>
                         @error('downpayment')
                             <span class="error-message">{{ $message }}</span>
                         @enderror
                     </div>
                </div>
            </div>

            <!-- Additional Notes Section -->
            <div class="form-section">
                <div class="section-header">
                    <i class="fas fa-sticky-note"></i>
                    <h2>Additional Notes</h2>
                </div>

                <div class="form-group">
                    <label for="notes">Special Requests or Notes</label>
                    <textarea id="notes" name="notes" placeholder="Enter any special requests or additional notes..." style="min-height: 100px; resize: vertical;">{{ old('notes') }}</textarea>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="button-group">
                <button type="submit" class="btn-submit primary">
                    <i class="fas fa-save"></i> Create Reservation
                </button>
                <a href="{{ route('reservations.index') }}" class="btn-submit secondary">Cancel</a>
            </div>
        </form>
    </div>

    <script>
        const roomTypeSelect = document.getElementById('room_type_id');
        const roomSelect = document.getElementById('room_id');
        const roomRateDisplay = document.getElementById('room_rate_display');
        const extraChargeDisplay = document.getElementById('extra_charge_display');
        const totalAmountDisplay = document.getElementById('total_amount_display');
        const paymentMethod = document.getElementById('payment_method');
        const gcashGroup = document.getElementById('gcash_group');

        function updateAvailableRooms() {
            const roomTypeId = roomTypeSelect.value;
            if (!roomTypeId) {
                roomSelect.innerHTML = '<option value="">Select a Room</option>';
                return;
            }

            fetch(`/api/available-rooms/${roomTypeId}`)
                .then(r => r.json())
                .then(rooms => {
                    roomSelect.innerHTML = '<option value="">Select a Room</option>';
                    rooms.forEach(room => {
                        const option = document.createElement('option');
                        option.value = room.id;
                        option.textContent = `${room.room_number} (Floor ${room.floor || 'N/A'})`;
                        roomSelect.appendChild(option);
                    });
                });
            
            calculateCharges();
        }

        function calculateCharges() {
             const selected = roomTypeSelect.options[roomTypeSelect.selectedIndex];
             const capacity = parseInt(selected.dataset.capacity) || 0;
             const pricePerNight = parseFloat(selected.dataset.price) || 0;
             const extraRate = parseFloat(selected.dataset.extra) || 0;
             
             const checkIn = document.getElementById('check_in').value;
             const checkOut = document.getElementById('check_out').value;
             const numGuests = parseInt(document.getElementById('number_of_guests').value) || 0;

             if (!checkIn || !checkOut || !pricePerNight) {
                  roomRateDisplay.textContent = '₱0.00';
                  extraChargeDisplay.textContent = '₱0.00';
                  totalAmountDisplay.textContent = '₱0.00';
                  return;
             }

             const checkInDate = new Date(checkIn);
             const checkOutDate = new Date(checkOut);
             
             if (checkOutDate <= checkInDate) {
                  roomRateDisplay.textContent = '₱0.00';
                  extraChargeDisplay.textContent = '₱0.00';
                  totalAmountDisplay.textContent = '₱0.00';
                  return;
             }

             // Calculate nights by counting calendar days (midnight to midnight)
             const checkInDateOnly = new Date(checkInDate.getFullYear(), checkInDate.getMonth(), checkInDate.getDate());
             const checkOutDateOnly = new Date(checkOutDate.getFullYear(), checkOutDate.getMonth(), checkOutDate.getDate());
             let nights = (checkOutDateOnly - checkInDateOnly) / (1000 * 60 * 60 * 24);
             // Ensure minimum 1 night
             nights = Math.max(1, Math.round(nights));
              const roomRate = pricePerNight * nights;
              const extraPersons = Math.max(0, numGuests - capacity);
              const extraCharge = extraPersons * extraRate * nights;
              const total = roomRate + extraCharge;

              roomRateDisplay.textContent = '₱' + roomRate.toFixed(2);
              extraChargeDisplay.textContent = '₱' + extraCharge.toFixed(2);
              totalAmountDisplay.textContent = '₱' + total.toFixed(2);
             }

        function toggleGCash() {
             const isGCash = paymentMethod.value === 'gcash';
             gcashGroup.style.display = isGCash ? 'block' : 'none';
             document.getElementById('gcash_required').style.display = isGCash ? 'inline' : 'none';
             document.getElementById('gcash_reference').required = isGCash;
         }

         function validateDownpayment() {
             const downpayment = parseFloat(document.getElementById('downpayment').value) || 0;
             const totalAmount = parseFloat(totalAmountDisplay.textContent.replace('₱', '')) || 0;
             const errorElement = document.getElementById('downpayment_error');
             const MIN_DOWNPAYMENT = 500;

             errorElement.style.display = 'none';
             errorElement.textContent = '';

             if (downpayment < MIN_DOWNPAYMENT) {
                 errorElement.textContent = `Down payment must be at least ₱${MIN_DOWNPAYMENT.toFixed(2)}.`;
                 errorElement.style.display = 'block';
                 return false;
             }

             if (downpayment < 0) {
                 errorElement.textContent = 'Down payment cannot be negative.';
                 errorElement.style.display = 'block';
                 return false;
             }

             if (downpayment > totalAmount && totalAmount > 0) {
                 errorElement.textContent = `Down payment cannot exceed total amount (₱${totalAmount.toFixed(2)}).`;
                 errorElement.style.display = 'block';
                 return false;
             }

             return true;
         }

         function updateCheckOutMinDate() {
              const checkInInput = document.getElementById('check_in');
              const checkOutInput = document.getElementById('check_out');
              
              if (checkInInput.value) {
                  // Set minimum check-out to check-in time
                  checkOutInput.min = checkInInput.value;
                  
                  // Auto-fill check-out with next day at 11:00 AM if not already set
                  if (!checkOutInput.value || checkOutInput.value < checkInInput.value) {
                      const checkInDate = new Date(checkInInput.value);
                      const checkOutDate = new Date(checkInDate);
                      checkOutDate.setDate(checkOutDate.getDate() + 1);
                      checkOutDate.setHours(11, 0);
                      
                      // Format as datetime-local
                      const year = checkOutDate.getFullYear();
                      const month = String(checkOutDate.getMonth() + 1).padStart(2, '0');
                      const day = String(checkOutDate.getDate()).padStart(2, '0');
                      const hours = String(checkOutDate.getHours()).padStart(2, '0');
                      const minutes = String(checkOutDate.getMinutes()).padStart(2, '0');
                      
                      checkOutInput.value = `${year}-${month}-${day}T${hours}:${minutes}`;
                      calculateCharges();
                  }
              }
          }



          document.addEventListener('DOMContentLoaded', () => {
                toggleGCash();
                
                // Add listener for check-in date changes
                document.getElementById('check_in').addEventListener('change', updateCheckOutMinDate);
                
                // Set initial check-out minimum date
                updateCheckOutMinDate();
                
                document.querySelector('form').addEventListener('submit', function(e) {
                    if (!validateDownpayment()) {
                        e.preventDefault();
                        return;
                    }
                });
            });
               </script>
         @endsection
