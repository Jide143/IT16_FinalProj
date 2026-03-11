@extends('layout')

@section('title', 'Reservation Details')
@section('page-title', 'Reservation Details')

@section('content')
    <style>
        .reservation-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 40px;
            gap: 20px;
        }

        .reservation-header h1 {
            font-size: 32px;
            font-weight: 700;
            color: #1a1a1a;
            margin: 0;
        }

        .reservation-header-left {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .reservation-status-badge {
            display: inline-flex;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            width: fit-content;
        }

        .reservation-status-badge.checked_in {
            background: #C8E6C9;
            color: #2E7D32;
        }

        .reservation-status-badge.reserved {
            background: #FFF3CD;
            color: #856404;
        }

        .reservation-status-badge.checked_out {
            background: #E3F2FD;
            color: #1565C0;
        }

        .info-cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 24px;
            margin-bottom: 32px;
        }

        .info-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            border: 1px solid #E8E8E8;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .info-card:hover {
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
        }

        .info-card-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
            padding-bottom: 16px;
            border-bottom: 2px solid #F0F0F0;
        }

        .info-card-header i {
            font-size: 20px;
        }

        .info-card-header h3 {
            font-size: 16px;
            font-weight: 700;
            margin: 0;
            color: #1a1a1a;
        }

        .info-row {
            margin-bottom: 16px;
        }

        .info-row:last-child {
            margin-bottom: 0;
        }

        .info-label {
            font-size: 11px;
            font-weight: 700;
            color: #999;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
            display: block;
        }

        .info-value {
            font-size: 15px;
            font-weight: 600;
            color: #1a1a1a;
        }

        .info-value-time {
            font-size: 13px;
            color: #666;
            margin-top: 4px;
        }

        .payment-card {
            background: linear-gradient(135deg, rgba(231, 76, 60, 0.05) 0%, rgba(236, 112, 99, 0.05) 100%);
            border: 2px solid #FFE8E5;
            border-radius: 12px;
            padding: 28px;
            margin-bottom: 32px;
        }

        .payment-card-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
            padding-bottom: 16px;
            border-bottom: 2px solid #FFD4CC;
        }

        .payment-card-header i {
            font-size: 24px;
            color: #E74C3C;
        }

        .payment-card-header h3 {
            font-size: 18px;
            font-weight: 700;
            margin: 0;
            color: #1a1a1a;
        }

        .payment-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
            margin-bottom: 24px;
        }

        .payment-item {
            background: white;
            padding: 20px;
            border-radius: 12px;
            border: 2px solid #F0F0F0;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .payment-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            height: 4px;
            width: 100%;
            background: linear-gradient(90deg, #0E6BA8, #07c4a8);
        }

        .payment-item:hover {
            border-color: #E0E0E0;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            transform: translateY(-2px);
        }

        .payment-item.total-item {
            background: linear-gradient(135deg, #F3F9FD 0%, #E8F5FF 100%);
            border-color: #D0E8F8;
        }

        .payment-item.total-item::before {
            background: linear-gradient(90deg, #0E6BA8, #0a4a7d);
        }

        .payment-item.paid-item {
            background: linear-gradient(135deg, #F1F8F4 0%, #E8F5F0 100%);
            border-color: #D4EDE8;
        }

        .payment-item.paid-item::before {
            background: linear-gradient(90deg, #27ae60, #1e8449);
        }

        .payment-item.pending-item {
            background: linear-gradient(135deg, #FDF4F0 0%, #FBE9E0 100%);
            border-color: #F5D5CC;
        }

        .payment-item.pending-item::before {
            background: linear-gradient(90deg, #E74C3C, #C0392B);
        }

        .payment-item.orange-item {
            background: linear-gradient(135deg, #FFFAF0 0%, #FFF5E8 100%);
            border-color: #F5E6D3;
        }

        .payment-item.orange-item::before {
            background: linear-gradient(90deg, #F39C12, #D68910);
        }

        .payment-item-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
        }

        .payment-item-icon {
            font-size: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .payment-item-label {
            font-size: 11px;
            font-weight: 700;
            color: #999;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 0;
            display: block;
        }

        .payment-item-value {
            font-size: 24px;
            font-weight: 800;
            margin-top: 10px;
        }

        .payment-item-value.total {
            color: #0E6BA8;
        }

        .payment-item-value.paid {
            color: #27ae60;
        }

        .payment-item-value.pending {
            color: #E74C3C;
        }

        .payment-item-value.orange {
            color: #F39C12;
        }

        .payment-item-desc {
            font-size: 12px;
            color: #999;
            margin-top: 8px;
            line-height: 1.4;
        }

        .payment-input-section {
            background: white;
            padding: 20px;
            border-radius: 8px;
            border: 2px dashed #FFD4CC;
        }

        .payment-input-section h4 {
            font-size: 13px;
            font-weight: 700;
            color: #1a1a1a;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 0 0 16px 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .payment-input-section h4 i {
            color: #E74C3C;
        }

        .payment-form {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 12px;
            align-items: flex-end;
        }

        .payment-form input {
            padding: 12px 16px;
            border: 2px solid #E8E8E8;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s ease;
        }

        .payment-form input:focus {
            outline: none;
            border-color: #E74C3C;
            box-shadow: 0 0 0 3px rgba(231, 76, 60, 0.1);
        }

        .payment-form button {
            padding: 12px 24px;
            background: #27ae60;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
        }

        .payment-form button:hover {
            background: #229954;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(39, 174, 96, 0.3);
        }

        .payment-complete {
            background: #F1F8F4;
            border: 2px solid #C8E6C9;
            padding: 20px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .payment-complete i {
            font-size: 24px;
            color: #27ae60;
        }

        .payment-complete p {
            font-size: 14px;
            color: #27ae60;
            margin: 0;
            font-weight: 600;
        }

        .action-section {
            background: linear-gradient(135deg, rgba(14, 107, 168, 0.05) 0%, rgba(7, 196, 168, 0.05) 100%);
            border: 2px solid #E3F2FD;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 32px;
        }

        .action-section-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }

        .action-section-header i {
            font-size: 20px;
            color: #0E6BA8;
        }

        .action-section-header h3 {
            font-size: 16px;
            font-weight: 700;
            margin: 0;
            color: #0E6BA8;
        }

        .action-buttons {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn-action {
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
        }

        .btn-action.success {
            background: #27ae60;
            color: white;
        }

        .btn-action.success:hover {
            background: #229954;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(39, 174, 96, 0.3);
        }

        .btn-action.warning {
            background: #F39C12;
            color: white;
        }

        .btn-action.warning:hover {
            background: #D68910;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(243, 156, 18, 0.3);
        }

        .print-receipt-btn {
            padding: 12px 24px;
            background: #0E6BA8;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            margin-top: 30px;
        }

        .print-receipt-btn:hover {
            background: #0a4a7d;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(14, 107, 168, 0.3);
        }

        /* Print Receipt Styles */
        @media print {
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body,
            html {
                background: white;
                width: 100%;
                height: 100%;
                font-family: 'Courier New', monospace;
                color: #333;
            }

            .reservation-header,
            .action-section,
            .payment-input-section,
            .print-receipt-btn,
            a,
            form:not([action*="destroy"]),
            .info-cards-grid,
            .payment-card,
            .card,
            .btn,
            div.page-title,
            .sidebar,
            nav {
                display: none !important;
            }

            .info-card,
            .payment-complete,
            .action-buttons,
            .info-card:hover {
                display: none !important;
            }

            /* Receipt Container */
            body::before {
                content: '';
                display: none;
            }

            main {
                margin: 0;
                padding: 0;
            }

            /* Receipt Wrapper */
            .reservation-header,
            .reservation-header * {
                display: none !important;
            }

            /* Create Receipt */
            .print-receipt-wrapper {
                width: 80mm;
                margin: 0 auto;
                font-family: 'Courier New', monospace;
                font-size: 12px;
                line-height: 1.4;
                padding: 0;
            }

            /* Hide all content, show only receipt */
            body > * {
                display: none !important;
            }

            body::after {
                content: 'Receipt will print here';
                display: none;
            }

            /* Receipt Print Styles - Create via CSS content would be too complex */
            /* Instead, we'll use the content below */
        }

        @page {
            size: 80mm 200mm;
            margin: 0;
            padding: 0;
        }

        @media print {
            body {
                margin: 0;
                padding: 0;
                width: 80mm;
            }

            /* Hide everything except essentials */
            .sidebar,
            .navbar,
            .header,
            .footer,
            .btn-primary,
            .btn-secondary,
            .btn-danger,
            .print-receipt-btn {
                display: none !important;
            }

            .reservation-header,
            .info-cards-grid,
            .payment-card,
            .card,
            .action-buttons,
            .action-section,
            .payment-input-section {
                display: none !important;
            }

            /* Print receipt content */
            body {
                background: white;
            }

            /* Create a receipt DIV to display */
            .receipt-print {
                width: 80mm;
                margin: 0;
                padding: 15px;
                font-family: 'Courier New', monospace;
                font-size: 11px;
                line-height: 1.5;
                border: 1px solid #000;
            }

            .receipt-header-print {
                text-align: center;
                border-bottom: 2px solid #000;
                padding-bottom: 10px;
                margin-bottom: 10px;
            }

            .hotel-name-print {
                font-size: 16px;
                font-weight: 900;
                letter-spacing: 1px;
                margin-bottom: 3px;
            }

            .hotel-contact-print {
                font-size: 9px;
                color: #666;
                margin-bottom: 5px;
            }

            .receipt-divider-print {
                text-align: center;
                letter-spacing: 6px;
                margin: 8px 0;
                color: #999;
                font-size: 10px;
            }

            .receipt-detail-print {
                margin-bottom: 8px;
            }

            .detail-row-print {
                display: flex;
                justify-content: space-between;
                font-size: 10px;
                margin-bottom: 3px;
                border-bottom: 1px dotted #ccc;
                padding-bottom: 2px;
            }

            .detail-label-print {
                font-weight: 700;
                flex: 0 0 45%;
            }

            .detail-value-print {
                text-align: right;
                flex: 1;
            }

            .receipt-table-print {
                width: 100%;
                border-collapse: collapse;
                margin: 8px 0;
                font-size: 10px;
            }

            .receipt-table-print th {
                border-bottom: 1px solid #000;
                text-align: left;
                font-weight: 900;
                padding: 3px 0;
                text-transform: uppercase;
                font-size: 9px;
            }

            .receipt-table-print td {
                padding: 3px 0;
                border-bottom: 1px dotted #ccc;
            }

            .receipt-table-print tr:last-child td {
                border-bottom: 1px solid #000;
                font-weight: 700;
            }

            .total-section-print {
                margin: 8px 0;
                border: 1px solid #000;
                padding: 8px;
                text-align: right;
            }

            .total-amount-print {
                font-size: 14px;
                font-weight: 900;
                margin: 3px 0;
            }

            .receipt-footer-print {
                text-align: center;
                padding-top: 10px;
                border-top: 2px solid #000;
                font-size: 9px;
                color: #666;
                margin-top: 10px;
            }

            .thank-you-print {
                font-weight: 700;
                margin-bottom: 5px;
            }
        }

        @media (max-width: 768px) {
            .reservation-header {
                flex-direction: column;
            }

            .info-cards-grid {
                grid-template-columns: 1fr;
            }

            .payment-grid {
                grid-template-columns: 1fr;
            }

            .payment-form {
                grid-template-columns: 1fr;
            }

            .payment-form button {
                width: 100%;
                justify-content: center;
            }
        }
    </style>

    <div class="reservation-header">
        <div class="reservation-header-left">
           <h1>{{ $reservation->reservation_code }}</h1>
           <span class="reservation-status-badge {{ $reservation->status }}">
               {{ ucfirst(str_replace('_', ' ', $reservation->status)) }}
           </span>
        </div>
        <div style="display: flex; gap: 12px;">
            <a href="{{ route('reservations.index') }}" class="btn btn-secondary" style="padding: 12px 20px; border-radius: 8px;">
                <i class="fas fa-arrow-left"></i> Back
            </a>
            <a href="{{ route('reservations.edit', $reservation) }}" class="btn btn-primary" style="padding: 12px 20px; border-radius: 8px;">
                <i class="fas fa-edit"></i> Edit
            </a>
        </div>
    </div>

    @php
        // Calculate dining total fresh - only count unpaid dining orders
        $diningTotal = 0;
        foreach($reservation->diningOrders as $order) {
            if(in_array($order->status, ['delivered', 'pending'])) {
                $diningTotal += $order->total_amount;
            }
        }
    @endphp

    <div class="info-cards-grid">
         <!-- Guest Information -->
         <div class="info-card">
             <div class="info-card-header" style="color: #0E6BA8;">
                 <i class="fas fa-user"></i>
                 <h3>Guest Information</h3>
             </div>
             <div class="info-row">
                 <span class="info-label">Full Name</span>
                 <div class="info-value">{{ $reservation->guest_first_name }} {{ $reservation->guest_last_name }}</div>
             </div>
             <div class="info-row">
                 <span class="info-label">Contact Number</span>
                 <div class="info-value">{{ $reservation->guest_phone }}</div>
             </div>
         </div>

         <!-- Room Information -->
         <div class="info-card">
             <div class="info-card-header" style="color: #07C4A8;">
                 <i class="fas fa-door-open"></i>
                 <h3>Room Information</h3>
             </div>
             <div class="info-row">
                 <span class="info-label">Room Number</span>
                 <div class="info-value" style="font-size: 20px; color: #0E6BA8;">{{ $reservation->room->room_number }}</div>
             </div>
             <div class="info-row">
                 <span class="info-label">Room Type</span>
                 <div class="info-value">{{ $reservation->room->roomType->name }}</div>
             </div>
             <div class="info-row">
                 <span class="info-label">Capacity</span>
                 <div class="info-value">{{ $reservation->room->roomType->capacity }} guests</div>
             </div>
         </div>

         <!-- Stay Details -->
         <div class="info-card">
             <div class="info-card-header" style="color: #F39C12;">
                 <i class="fas fa-calendar-check"></i>
                 <h3>Stay Details</h3>
             </div>
             <div class="info-row">
                 <span class="info-label">Check-in</span>
                 <div class="info-value">{{ $reservation->check_in->format('M d, Y') }}</div>
                 <div class="info-value-time">{{ $reservation->check_in->format('h:i A') }}</div>
             </div>
             <div class="info-row">
                 <span class="info-label">Check-out</span>
                 <div class="info-value">{{ $reservation->check_out->format('M d, Y') }}</div>
                 <div class="info-value-time">{{ $reservation->check_out->format('h:i A') }}</div>
             </div>
             <div class="info-row">
                 <span class="info-label">Guests</span>
                 <div class="info-value">{{ $reservation->number_of_guests }} ({{ $reservation->extra_persons }} extra)</div>
             </div>
         </div>

         <!-- Dining Orders Summary -->
         <div class="info-card">
             <div class="info-card-header" style="color: #27AE60;">
                 <i class="fas fa-utensils"></i>
                 <h3>Dining Orders</h3>
             </div>
             @if($reservation->diningOrders->count() > 0)
                 <div class="info-row">
                     <span class="info-label">Total Orders</span>
                     <div class="info-value">{{ $reservation->diningOrders->count() }}</div>
                 </div>
                 <div class="info-row">
                     <span class="info-label">Delivered</span>
                     <div class="info-value">{{ $reservation->diningOrders->where('status', 'delivered')->count() }}</div>
                 </div>
                 <div class="info-row">
                     <span class="info-label">Total Amount</span>
                     <div class="info-value" style="color: #27AE60;">₱{{ number_format($diningTotal, 2) }}</div>
                 </div>
                 <div style="margin-top: 16px; padding-top: 16px; border-top: 1px solid #E0E0E0;">
                     <button onclick="openDiningModal()" style="width: 100%; padding: 10px 16px; background: #27AE60; color: white; border: none; border-radius: 6px; font-weight: 700; cursor: pointer; transition: all 0.3s ease; display: flex; align-items: center; justify-content: center; gap: 8px; font-size: 13px;" onmouseover="this.style.background='#229954'" onmouseout="this.style.background='#27AE60'">
                         <i class="fas fa-eye"></i> View Details
                     </button>
                 </div>
             @else
                 <div style="color: #999; font-size: 13px; margin-top: 8px;">No dining orders yet</div>
             @endif
         </div>

         <!-- Room Add-ons -->
         <div class="info-card">
             <div class="info-card-header" style="color: #E67E22;">
                 <i class="fas fa-gift"></i>
                 <h3>Room Add-ons</h3>
             </div>
             @if($reservation->addOns->count() > 0)
                 <div style="margin-bottom: 16px;">
                     @foreach($reservation->addOns as $addon)
                         <div style="padding: 12px 0; border-bottom: 1px solid #E0E0E0; display: flex; justify-content: space-between; align-items: center; gap: 12px;">
                             <div style="flex: 1;">
                                 <span style="font-weight: 600; display: block; color: #1a1a1a;">{{ $addon->name }}</span>
                                 <div style="font-size: 12px; color: #999; margin-top: 4px;">{{ $addon->pivot->quantity }} × ₱{{ number_format($addon->pivot->price, 2) }}</div>
                             </div>
                             <span style="font-weight: 700; color: #E67E22; white-space: nowrap;">₱{{ number_format($addon->pivot->price * $addon->pivot->quantity, 2) }}</span>
                             <form action="{{ route('reservations.removeAddOn', [$reservation, $addon->id]) }}" method="POST" style="margin: 0; display: inline;" onsubmit="return confirm('Remove this add-on?');">
                                 @csrf
                                 @method('DELETE')
                                 <button type="submit" style="background: none; border: none; color: #E74C3C; cursor: pointer; padding: 4px 8px; font-size: 16px; transition: all 0.3s ease;" title="Remove add-on" onmouseover="this.style.color='#C0392B'" onmouseout="this.style.color='#E74C3C'">
                                     <i class="fas fa-trash"></i>
                                 </button>
                             </form>
                         </div>
                     @endforeach
                 </div>
                 <form action="{{ route('reservations.addAddOns', $reservation) }}" method="POST" style="display: grid; grid-template-columns: 1fr 60px auto; gap: 10px; padding-top: 16px; border-top: 2px solid #E0E0E0; width: 100%;">
                      @csrf
                     <select name="addon_id" style="padding: 10px 12px; border: 1px solid #DDD; border-radius: 6px; font-size: 14px; background-color: white; cursor: pointer; transition: all 0.3s ease; min-width: 0;" onchange="this.style.borderColor=this.value?'#0E6BA8':'#DDD'">
                          <option value="">Add another...</option>
                          @php $existingAddonIds = $reservation->addOns->pluck('id')->toArray(); @endphp
                          @foreach($availableAddOns as $addon)
                              @if(!in_array($addon->id, $existingAddonIds))
                                  <option value="{{ $addon->id }}">{{ $addon->name }} - ₱{{ number_format($addon->price, 2) }}</option>
                              @endif
                          @endforeach
                      </select>
                     <input type="number" name="quantity" min="1" value="1" style="padding: 10px 12px; border: 1px solid #DDD; border-radius: 6px; font-size: 14px; text-align: center; transition: all 0.3s ease;" onfocus="this.style.borderColor='#0E6BA8'" onblur="this.style.borderColor='#DDD'">
                     <button type="submit" style="padding: 10px 16px; background: #0E6BA8; color: white; border: none; border-radius: 6px; font-weight: 700; cursor: pointer; transition: all 0.3s ease; display: flex; align-items: center; justify-content: center; gap: 6px; font-size: 13px; white-space: nowrap;" onmouseover="this.style.background='#0a4a7d'" onmouseout="this.style.background='#0E6BA8'">
                          <i class="fas fa-plus"></i> Add
                      </button>
                  </form>
             @else
                <p style="color: #999; margin: 0 0 16px 0;">No add-ons selected</p>
                <form action="{{ route('reservations.addAddOns', $reservation) }}" method="POST" style="display: grid; grid-template-columns: 1fr 60px auto; gap: 10px; width: 100%;">
                     @csrf
                    <select name="addon_id" style="padding: 10px 12px; border: 1px solid #DDD; border-radius: 6px; font-size: 14px; background-color: white; cursor: pointer; transition: all 0.3s ease; min-width: 0;" onchange="this.style.borderColor=this.value?'#0E6BA8':'#DDD'">
                         <option value="">Select add-on...</option>
                         @foreach($availableAddOns as $addon)
                             <option value="{{ $addon->id }}">{{ $addon->name }} - ₱{{ number_format($addon->price, 2) }}</option>
                         @endforeach
                     </select>
                    <input type="number" name="quantity" min="1" value="1" style="padding: 10px 12px; border: 1px solid #DDD; border-radius: 6px; font-size: 14px; text-align: center; transition: all 0.3s ease;" onfocus="this.style.borderColor='#0E6BA8'" onblur="this.style.borderColor='#DDD'">
                    <button type="submit" style="padding: 10px 16px; background: #0E6BA8; color: white; border: none; border-radius: 6px; font-weight: 700; cursor: pointer; transition: all 0.3s ease; display: flex; align-items: center; justify-content: center; gap: 6px; font-size: 13px; white-space: nowrap;" onmouseover="this.style.background='#0a4a7d'" onmouseout="this.style.background='#0E6BA8'">
                         <i class="fas fa-plus"></i> Add
                     </button>
                 </form>
             @endif
         </div>
    </div>

    <!-- Payment Information -->
     <div class="payment-card">
         <div class="payment-card-header">
             <i class="fas fa-credit-card"></i>
             <h3>Payment Details</h3>
         </div>

         @php
             $checkIn = $reservation->check_in;
             $checkOut = $reservation->check_out;
             
             // Calculate nights correctly using calendar days (midnight to midnight)
             $checkInDate = $checkIn->copy()->startOfDay();
             $checkOutDate = $checkOut->copy()->startOfDay();
             $daysDifference = abs($checkOutDate->diffInDays($checkInDate));
             $nights = max(1, (int)$daysDifference);
             \Log::info('Show page night calc:', [
                 'check_in' => $checkIn->format('Y-m-d H:i:s'),
                 'check_out' => $checkOut->format('Y-m-d H:i:s'),
                 'days_diff' => $daysDifference,
                 'nights' => $nights,
             ]);
             
             // Get the actual per-night rate from the room type
             $perNight = 0;
             if ($reservation->room && $reservation->room->roomType) {
                 $perNight = $reservation->room->roomType->price_per_night;
             } else {
                 // Fallback: calculate from stored room_rate
                 $perNight = $reservation->room_rate / max(1, $nights);
             }
             
             // Recalculate room rate with corrected nights for display
             $calculatedRoomRate = $perNight * $nights;
         @endphp

         @php
             $addOnsTotal = $reservation->getAddOnsTotal();
         @endphp
         @php
             // Calculate UNPAID dining total only
             $unpaidDiningTotal = 0;
             foreach ($reservation->diningOrders as $order) {
                 if (!$order->is_paid && in_array($order->status, ['delivered', 'pending'])) {
                     $unpaidDiningTotal += $order->total_amount;
                 }
             }
         @endphp
         @php
             // Calculate totals correctly
             $roomTotal = $reservation->total_amount; // Room + extra persons + add-ons
             $totalAllCharges = $roomTotal + $unpaidDiningTotal;
             
             // Calculate what was actually paid: Total - Balance Due
             $roomBalanceDue = max(0, $reservation->remaining_balance);
             $diningBalanceDue = max(0, $unpaidDiningTotal);
             $totalBalanceDue = $roomBalanceDue + $diningBalanceDue;
             
             // Amount Paid = Total Charges - Balance Due
             $totalAmountPaid = max(0, $totalAllCharges - $totalBalanceDue);
         @endphp
         
         <div class="payment-grid">
              <div class="payment-item total-item">
                  <div class="payment-item-header">
                      <div class="payment-item-icon" style="color: #0E6BA8;"><i class="fas fa-door-open"></i></div>
                      <span class="payment-item-label">Room & Add-ons Total</span>
                  </div>
                  <div class="payment-item-value total">₱{{ number_format($roomTotal, 2) }}</div>
              </div>
              <div class="payment-item total-item">
                  <div class="payment-item-header">
                      <div class="payment-item-icon" style="color: #0E6BA8;"><i class="fas fa-calendar-alt"></i></div>
                      <span class="payment-item-label">Room Rate Breakdown</span>
                  </div>
                  <div class="payment-item-value total">₱{{ number_format($perNight, 2) }}<span style="font-size: 12px; color: #999;">/night</span></div>
                  <div class="payment-item-desc">{{ $checkIn->format('M d') }} – {{ $checkOut->format('M d') }} = {{ $nights }} night(s)<br/>= ₱{{ number_format($calculatedRoomRate, 2) }}</div>
              </div>
             @if($reservation->extra_persons > 0)
                 <div class="payment-item total-item">
                     <div class="payment-item-header">
                         <div class="payment-item-icon" style="color: #0E6BA8;"><i class="fas fa-users"></i></div>
                         <span class="payment-item-label">Extra Person Charge</span>
                     </div>
                     <div class="payment-item-value total">₱{{ number_format($reservation->extra_person_charge, 2) }}</div>
                     <div class="payment-item-desc">{{ $reservation->extra_persons }} extra guest(s) × ₱{{ number_format($reservation->room->roomType->extra_person_rate, 2) }}/night × {{ $nights }} night(s)</div>
                 </div>
             @endif
             @if($addOnsTotal > 0 || $reservation->addOns->count() > 0)
                 <div class="payment-item total-item">
                     <div class="payment-item-header">
                         <div class="payment-item-icon" style="color: #0E6BA8;"><i class="fas fa-plus-square"></i></div>
                         <span class="payment-item-label">Add-ons Total</span>
                     </div>
                     <div class="payment-item-value total">₱{{ number_format($addOnsTotal, 2) }}</div>
                     <div class="payment-item-desc">{{ $reservation->addOns->count() }} add-on(s)</div>
                 </div>
             @endif
             
             <!-- Dining Orders Total Card -->
             <div class="payment-item orange-item">
                 <div class="payment-item-header">
                     <div class="payment-item-icon" style="color: #F39C12;"><i class="fas fa-utensils"></i></div>
                     <span class="payment-item-label">Dining Orders Total</span>
                 </div>
                 <div class="payment-item-value orange">₱{{ number_format($diningTotal, 2) }}</div>
                 <div class="payment-item-desc">{{ $reservation->diningOrders->count() }} order(s)</div>
             </div>
             
             <div class="payment-item total-item">
                 <div class="payment-item-header">
                     <div class="payment-item-icon" style="color: #0E6BA8;"><i class="fas fa-receipt"></i></div>
                     <span class="payment-item-label">Grand Total</span>
                 </div>
                 <div class="payment-item-value total">₱{{ number_format($totalAllCharges, 2) }}</div>
                 <div class="payment-item-desc">Room + Add-ons + Dining Orders</div>
             </div>
             
             <!-- Down Payment (Read-only Display) -->
             <div class="payment-item paid-item">
                 <div class="payment-item-header">
                     <div class="payment-item-icon" style="color: #27ae60;"><i class="fas fa-money-bill-wave"></i></div>
                     <span class="payment-item-label">Down Payment (Initial)</span>
                 </div>
                 <div class="payment-item-value paid">₱{{ number_format($reservation->downpayment, 2) }}</div>
                 <div class="payment-item-desc">{{ ucfirst($reservation->payment_method) }}@if($reservation->gcash_reference) • Ref: {{ $reservation->gcash_reference }}@endif</div>
             </div>

             <!-- Additional Payments -->
             @php
                 $additionalPayments = $totalAmountPaid - $reservation->downpayment;
             @endphp
             <div class="payment-item orange-item">
                 <div class="payment-item-header">
                     <div class="payment-item-icon" style="color: #F39C12;"><i class="fas fa-plus-circle"></i></div>
                     <span class="payment-item-label">Additional Payments</span>
                 </div>
                 <div class="payment-item-value orange">₱{{ number_format(max(0, $additionalPayments), 2) }}</div>
                 <div class="payment-item-desc">Payments made after initial down payment</div>
             </div>

             <!-- Total Amount Paid -->
             <div class="payment-item paid-item">
                 <div class="payment-item-header">
                     <div class="payment-item-icon" style="color: #27ae60;"><i class="fas fa-check-circle"></i></div>
                     <span class="payment-item-label">Total Amount Paid</span>
                 </div>
                 <div class="payment-item-value paid">₱{{ number_format($totalAmountPaid, 2) }}</div>
                 <div class="payment-item-desc">Down payment + Additional payments</div>
             </div>

             <div class="payment-item pending-item">
                 <div class="payment-item-header">
                     <div class="payment-item-icon" style="color: #E74C3C;"><i class="fas fa-exclamation-circle"></i></div>
                     <span class="payment-item-label">Balance Due</span>
                 </div>
                 <div class="payment-item-value pending">₱{{ number_format($totalBalanceDue, 2) }}</div>
                 <div class="payment-item-desc">Amount remaining to be paid</div>
             </div>
             </div>

        @php
            $totalBalance = $reservation->remaining_balance + $diningTotal;
        @endphp
        @if($totalBalance > 0)
             <div class="payment-input-section">
                  <h4><i class="fas fa-plus-circle"></i> Add Payment</h4>
                  <form action="{{ route('reservations.addPayment', $reservation) }}" method="POST">
                      @csrf
                      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 12px;">
                          <div style="grid-column: 1 / -1;">
                              <label style="font-size: 12px; font-weight: 700; color: #1a1a1a; text-transform: uppercase; display: block; margin-bottom: 6px;">Payment Amount</label>
                              <input type="number" name="payment_amount" placeholder="Enter payment amount (₱)" step="0.01" min="0.01" max="{{ $totalBalance }}" required style="width: 100%; padding: 10px 12px; border: 2px solid #E8E8E8; border-radius: 8px; font-size: 14px;">
                          </div>
                          <div>
                              <label style="font-size: 12px; font-weight: 700; color: #1a1a1a; text-transform: uppercase; display: block; margin-bottom: 6px;">Payment Method</label>
                              <select name="payment_method" id="paymentMethod" required style="width: 100%; padding: 10px 12px; border: 2px solid #E8E8E8; border-radius: 8px; font-size: 14px;">
                                  <option value="cash">Cash</option>
                                  <option value="gcash">GCash</option>
                              </select>
                          </div>
                          <div id="gcashRefDiv" style="display: none;">
                              <label style="font-size: 12px; font-weight: 700; color: #1a1a1a; text-transform: uppercase; display: block; margin-bottom: 6px;">GCash Reference # <span style="color: #E74C3C;">*</span></label>
                              <input type="text" name="balance_gcash_reference" placeholder="Enter 9-digit reference" pattern="\d{9}" maxlength="9" inputmode="numeric" style="width: 100%; padding: 10px 12px; border: 2px solid #E8E8E8; border-radius: 8px; font-size: 14px;">
                              <span style="font-size: 11px; color: #999; display: block; margin-top: 4px;">Must be exactly 9 digits</span>
                          </div>
                          <div style="grid-column: 1 / -1;">
                              <button type="submit" style="width: 100%; padding: 12px 24px; background: #27ae60; color: white; border: none; border-radius: 8px; font-weight: 700; cursor: pointer; transition: all 0.3s ease; display: flex; align-items: center; justify-content: center; gap: 8px; font-size: 14px;">
                                  <i class="fas fa-check"></i> Add Payment
                              </button>
                          </div>
                      </div>
                  </form>
                  @if($errors->has('payment_amount'))
                      <p style="color: #e74c3c; font-size: 12px; margin-top: 10px;"><i class="fas fa-exclamation-circle"></i> {{ $errors->first('payment_amount') }}</p>
                  @endif
                  @if($errors->has('balance_gcash_reference'))
                      <p style="color: #e74c3c; font-size: 12px; margin-top: 10px;"><i class="fas fa-exclamation-circle"></i> {{ $errors->first('balance_gcash_reference') }}</p>
                  @endif
              </div>
          @else
             <div class="payment-complete">
                 <i class="fas fa-check-circle"></i>
                 <p>Payment is complete. Guest can now check out.</p>
             </div>
         @endif
    </div>

    @if($reservation->status === 'reserved' || $reservation->status === 'checked_in')
         <div class="action-section">
             <div class="action-section-header">
                 <i class="fas fa-tasks"></i>
                 <h3>Guest Actions</h3>
             </div>
             <div class="action-buttons">
                 @if($reservation->status === 'reserved')
                     <form action="{{ route('reservations.check-in', $reservation) }}" method="POST" style="margin: 0;">
                         @csrf
                         <button type="submit" class="btn-action success">
                             <i class="fas fa-sign-in-alt"></i> Check In Guest
                         </button>
                     </form>
                 @elseif($reservation->status === 'checked_in')
                     <button type="button" class="btn-action" style="background: #9C27B0; color: white;" onclick="showExtendStayModal()">
                         <i class="fas fa-calendar-plus"></i> Extend Stay
                     </button>
                     @if($totalBalanceDue > 0)
                         <button type="button" class="btn-action" style="background: #E91E63; color: white; opacity: 0.6; cursor: not-allowed;" disabled title="Outstanding balance: ₱{{ number_format($totalBalanceDue, 2) }}" onclick="showBalanceError()">
                             <i class="fas fa-sign-out-alt"></i> Early Checkout
                         </button>
                     @else
                         <button type="button" class="btn-action" style="background: #E91E63; color: white;" onclick="showEarlyCheckoutModal()">
                             <i class="fas fa-sign-out-alt"></i> Early Checkout
                         </button>
                     @endif
                     <button type="button" class="btn-action" style="background: #FF9800; color: white;" onclick="showChangeRoomModal()">
                         <i class="fas fa-door-open"></i> Change Room
                     </button>
                     @if($totalBalanceDue > 0)
                         <button type="button" class="btn-action warning" style="opacity: 0.6; cursor: not-allowed;" disabled title="Outstanding balance: ₱{{ number_format($totalBalanceDue, 2) }}" onclick="showBalanceError()">
                             <i class="fas fa-sign-out-alt"></i> Check Out Guest
                         </button>
                         <div style="display: flex; align-items: center; gap: 8px; padding: 12px 16px; background: #FFEBEE; border: 2px solid #EF5350; border-radius: 8px; color: #C62828;">
                             <i class="fas fa-exclamation-circle" style="font-size: 18px;"></i>
                             <div>
                                 <div style="font-weight: 700; font-size: 14px;">Outstanding Balance</div>
                                 <div style="font-size: 13px;">₱{{ number_format($totalBalanceDue, 2) }} remaining. Please collect full payment before checking out.</div>
                             </div>
                         </div>
                     @else
                         <form action="{{ route('reservations.check-out', $reservation) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Confirm check-out for {{ $reservation->guest_first_name }} {{ $reservation->guest_last_name }}?');">
                             @csrf
                             <button type="submit" class="btn-action warning">
                                 <i class="fas fa-sign-out-alt"></i> Check Out Guest
                             </button>
                         </form>
                     @endif
                 @endif
             </div>
         </div>
     @endif

     <!-- Extend Stay Modal -->
     <div id="extendStayModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0, 0, 0, 0.6); z-index: 9999; align-items: center; justify-content: center;">
         <div style="background: white; border-radius: 12px; padding: 30px; max-width: 500px; width: 90%; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);">
             <h2 style="margin: 0 0 20px 0; color: #1a1a1a;">Extend Stay</h2>
             <form action="{{ route('reservations.extendStay', $reservation) }}" method="POST">
                 @csrf
                 <div style="margin-bottom: 20px;">
                     <label style="display: block; margin-bottom: 8px; font-weight: 700; color: #1a1a1a;">Current Check-out: {{ $reservation->check_out->format('M d, Y h:i A') }}</label>
                     <label style="display: block; margin-bottom: 8px; font-weight: 700; color: #1a1a1a;">New Check-out Date & Time</label>
                     <input type="datetime-local" name="new_checkout" min="{{ $reservation->check_out->format('Y-m-dTH:i') }}" required style="width: 100%; padding: 12px; border: 2px solid #E0E0E0; border-radius: 8px; font-size: 14px;">
                 </div>
                 <div style="display: flex; gap: 10px;">
                     <button type="submit" style="flex: 1; padding: 12px; background: #9C27B0; color: white; border: none; border-radius: 8px; font-weight: 700; cursor: pointer;">Extend Stay</button>
                     <button type="button" onclick="closeExtendStayModal()" style="flex: 1; padding: 12px; background: #E0E0E0; color: #1a1a1a; border: none; border-radius: 8px; font-weight: 700; cursor: pointer;">Cancel</button>
                 </div>
             </form>
         </div>
         </div>

         <!-- Early Checkout Modal -->
         <div id="earlyCheckoutModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0, 0, 0, 0.6); z-index: 9999; align-items: center; justify-content: center;">
         <div style="background: white; border-radius: 12px; padding: 30px; max-width: 500px; width: 90%; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);">
             <h2 style="margin: 0 0 20px 0; color: #1a1a1a;">Early Checkout</h2>
             <form action="{{ route('reservations.earlyCheckout', $reservation) }}" method="POST" onsubmit="return validateEarlyCheckout();">
                 @csrf
                 <div style="margin-bottom: 20px;">
                     <label style="display: block; margin-bottom: 8px; font-weight: 700; color: #1a1a1a;">Original Check-out: {{ $reservation->check_out->format('M d, Y h:i A') }}</label>
                     <label style="display: block; margin-bottom: 8px; font-weight: 700; color: #1a1a1a;">Early Check-out Date & Time</label>
                     <input type="datetime-local" id="earlyCheckoutInput" name="early_checkout" min="{{ $reservation->check_in->format('Y-m-dTH:i') }}" max="{{ $reservation->check_out->format('Y-m-dTH:i') }}" required style="width: 100%; padding: 12px; border: 2px solid #E0E0E0; border-radius: 8px; font-size: 14px;" onchange="calculateEarlyCheckoutCost()">
                 </div>
                 <div id="earlyCheckoutCalculation" style="margin-bottom: 20px; padding: 15px; background: #F5F5F5; border-radius: 8px; display: none;">
                     <div style="margin-bottom: 10px;">
                         <span style="font-weight: 700; color: #1a1a1a;">Original Cost:</span>
                         <span id="originalCost" style="color: #666;">₱0.00</span>
                     </div>
                     <div style="margin-bottom: 10px;">
                         <span style="font-weight: 700; color: #1a1a1a;">Actual Cost (based on actual nights):</span>
                         <span id="actualCost" style="color: #666;">₱0.00</span>
                     </div>
                     <div style="padding-top: 10px; border-top: 1px solid #E0E0E0;">
                         <span style="font-weight: 700; color: #E91E63;">Refund Amount:</span>
                         <span id="refundAmount" style="color: #E91E63; font-weight: 700; font-size: 16px;">₱0.00</span>
                     </div>
                 </div>
                 <div style="display: flex; gap: 10px;">
                     <button type="submit" style="flex: 1; padding: 12px; background: #E91E63; color: white; border: none; border-radius: 8px; font-weight: 700; cursor: pointer;">Process Early Checkout</button>
                     <button type="button" onclick="closeEarlyCheckoutModal()" style="flex: 1; padding: 12px; background: #E0E0E0; color: #1a1a1a; border: none; border-radius: 8px; font-weight: 700; cursor: pointer;">Cancel</button>
                 </div>
             </form>
         </div>
         </div>

         <!-- Change Room Modal -->
     <div id="changeRoomModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0, 0, 0, 0.6); z-index: 9999; align-items: center; justify-content: center;">
         <div style="background: white; border-radius: 12px; padding: 30px; max-width: 500px; width: 90%; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);">
             <h2 style="margin: 0 0 20px 0; color: #1a1a1a;">Change Room</h2>
             <form action="{{ route('reservations.changeRoom', $reservation) }}" method="POST">
                 @csrf
                 <div style="margin-bottom: 20px;">
                     <label style="display: block; margin-bottom: 8px; font-weight: 700; color: #1a1a1a;">Current Room: {{ $reservation->room->room_number }} - {{ $reservation->room->roomType->name }}</label>
                     <label style="display: block; margin-bottom: 8px; font-weight: 700; color: #1a1a1a;">Select New Room</label>
                     <select name="new_room_id" required style="width: 100%; padding: 12px; border: 2px solid #E0E0E0; border-radius: 8px; font-size: 14px;">
                         <option value="">-- Select a room --</option>
                         @foreach(\App\Models\Room::where('status', 'available')->orWhere('id', $reservation->room_id)->get() as $room)
                             <option value="{{ $room->id }}" {{ $room->id === $reservation->room_id ? 'selected' : '' }}>
                                 Room {{ $room->room_number }} - {{ $room->roomType->name }} (₱{{ number_format($room->roomType->price_per_night, 2) }}/night)
                             </option>
                         @endforeach
                     </select>
                 </div>
                 <div style="display: flex; gap: 10px;">
                     <button type="submit" style="flex: 1; padding: 12px; background: #FF9800; color: white; border: none; border-radius: 8px; font-weight: 700; cursor: pointer;">Change Room</button>
                     <button type="button" onclick="closeChangeRoomModal()" style="flex: 1; padding: 12px; background: #E0E0E0; color: #1a1a1a; border: none; border-radius: 8px; font-weight: 700; cursor: pointer;">Cancel</button>
                 </div>
             </form>
         </div>
     </div>

     <script>
         function showExtendStayModal() {
             document.getElementById('extendStayModal').style.display = 'flex';
             document.body.style.overflow = 'hidden';
         }
         function closeExtendStayModal() {
             document.getElementById('extendStayModal').style.display = 'none';
             document.body.style.overflow = 'auto';
         }
         function showChangeRoomModal() {
             document.getElementById('changeRoomModal').style.display = 'flex';
             document.body.style.overflow = 'hidden';
         }
         function closeChangeRoomModal() {
             document.getElementById('changeRoomModal').style.display = 'none';
             document.body.style.overflow = 'auto';
         }
         function showEarlyCheckoutModal() {
             document.getElementById('earlyCheckoutModal').style.display = 'flex';
             document.body.style.overflow = 'hidden';
         }
         function closeEarlyCheckoutModal() {
             document.getElementById('earlyCheckoutModal').style.display = 'none';
             document.body.style.overflow = 'auto';
         }
         document.getElementById('extendStayModal')?.addEventListener('click', function(e) {
             if (e.target === this) closeExtendStayModal();
         });
         document.getElementById('changeRoomModal')?.addEventListener('click', function(e) {
             if (e.target === this) closeChangeRoomModal();
         });
         document.getElementById('earlyCheckoutModal')?.addEventListener('click', function(e) {
             if (e.target === this) closeEarlyCheckoutModal();
         });

         // Early Checkout Cost Calculation
         const checkInDate = new Date('{{ $reservation->check_in->format('Y-m-dTH:i') }}');
         const originalCheckOutDate = new Date('{{ $reservation->check_out->format('Y-m-dTH:i') }}');
         const pricePerNight = {{ $reservation->room->roomType->price_per_night }};

         function calculateNights(fromDate, toDate) {
             // Calculate nights by counting calendar days (midnight to midnight)
             const from = new Date(fromDate.getFullYear(), fromDate.getMonth(), fromDate.getDate());
             const to = new Date(toDate.getFullYear(), toDate.getMonth(), toDate.getDate());
             const msDiff = to - from;
             const daysDiff = msDiff / (1000 * 60 * 60 * 24);
             return Math.max(1, Math.round(daysDiff));
         }

         function calculateEarlyCheckoutCost() {
             const earlyCheckoutInput = document.getElementById('earlyCheckoutInput');
             const earlyCheckoutValue = earlyCheckoutInput.value;

             if (!earlyCheckoutValue) {
                 document.getElementById('earlyCheckoutCalculation').style.display = 'none';
                 return;
             }

             const earlyCheckOutDate = new Date(earlyCheckoutValue);

             // Calculate original nights (calendar days)
             const originalNights = calculateNights(checkInDate, originalCheckOutDate);

             // Calculate actual nights stayed (calendar days)
             const actualNights = calculateNights(checkInDate, earlyCheckOutDate);

             const originalCost = originalNights * pricePerNight;
             const actualCost = actualNights * pricePerNight;
             const refund = originalCost - actualCost;

             document.getElementById('originalCost').textContent = '₱' + originalCost.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
             document.getElementById('actualCost').textContent = '₱' + actualCost.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
             document.getElementById('refundAmount').textContent = '₱' + refund.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');

             document.getElementById('earlyCheckoutCalculation').style.display = 'block';
         }

         function validateEarlyCheckout() {
             const earlyCheckoutInput = document.getElementById('earlyCheckoutInput');
             const earlyCheckoutValue = earlyCheckoutInput.value;

             if (!earlyCheckoutValue) {
                 alert('Please select an early checkout date and time.');
                 return false;
             }

             const earlyCheckOutDate = new Date(earlyCheckoutValue);
             if (earlyCheckOutDate <= checkInDate) {
                 alert('Early checkout date must be after check-in date.');
                 return false;
             }

             if (earlyCheckOutDate >= originalCheckOutDate) {
                 alert('Early checkout date must be before original checkout date.');
                 return false;
             }

             return confirm('Confirm early checkout? A refund will be processed for the unused nights.');
         }
         </script>

    <script>
         function showBalanceError() {
             alert('❌ Cannot check out with outstanding balance.\n\nBalance Due: ₱{{ number_format($totalBalanceDue, 2) }}\n\nPlease collect the remaining balance before proceeding with check-out.');
         }

         // Show/hide GCash reference field based on payment method
         const paymentMethodSelect = document.getElementById('paymentMethod');
         const gcashRefDiv = document.getElementById('gcashRefDiv');
         const gcashRefInput = document.querySelector('input[name="balance_gcash_reference"]');

         if (paymentMethodSelect) {
             paymentMethodSelect.addEventListener('change', function() {
                 if (this.value === 'gcash') {
                     gcashRefDiv.style.display = 'block';
                     gcashRefInput.required = true;
                 } else {
                     gcashRefDiv.style.display = 'none';
                     gcashRefInput.required = false;
                 }
             });
         }
     </script>

    @if($reservation->notes)
        <div class="info-card" style="margin-bottom: 32px;">
            <div class="info-card-header" style="color: #F39C12;">
                <i class="fas fa-sticky-note"></i>
                <h3>Notes</h3>
            </div>
            <div style="color: #1a1a1a; line-height: 1.8; font-size: 14px;">
                {{ $reservation->notes }}
            </div>
        </div>
    @endif

    <!-- Dining Orders Modal -->
    @if($reservation->diningOrders->count() > 0)
        <div id="diningModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0, 0, 0, 0.6); z-index: 9999; align-items: center; justify-content: center; padding: 20px;">
            <div style="background: white; border-radius: 12px; width: 100%; max-width: 650px; max-height: 85vh; display: flex; flex-direction: column; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);">
                <!-- Modal Header -->
                <div style="background: linear-gradient(135deg, rgba(39, 174, 96, 0.15) 0%, rgba(34, 153, 84, 0.1) 100%); border-bottom: 2px solid #E0E0E0; padding: 24px; display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; flex-shrink: 0;">
                    <div style="flex: 1;">
                        <h2 style="margin: 0 0 8px 0; color: #1a1a1a; font-size: 22px; font-weight: 700;">Order Details</h2>
                        <p style="margin: 0; color: #999; font-size: 13px;"><i class="fas fa-shopping-bag" style="margin-right: 6px; color: #27AE60;"></i>{{ $reservation->diningOrders->count() }} order(s) • <strong style="color: #27AE60;">₱{{ number_format($diningTotal, 2) }}</strong> total</p>
                    </div>
                    <button onclick="closeDiningModal()" style="background: none; border: none; font-size: 28px; color: #999; cursor: pointer; padding: 0; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; border-radius: 50%; transition: all 0.3s ease;" onmouseover="this.style.background='#F0F0F0'" onmouseout="this.style.background='none'" title="Close (Esc)">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <!-- Modal Content (Scrollable) -->
                <div style="flex: 1; overflow-y: auto; padding: 0;">
                    <div style="padding: 24px;">
                        @foreach($reservation->diningOrders as $order)
                            @php
                                $items = json_decode($order->items_json, true);
                            @endphp
                            <div style="margin-bottom: 24px; padding-bottom: 24px; border-bottom: 1px solid #E0E0E0;">
                                <!-- Order Header -->
                                <div style="margin-bottom: 16px;">
                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; gap: 12px;">
                                        <div style="flex: 1;">
                                            <span style="font-weight: 700; color: #1a1a1a; font-size: 16px; display: block;">{{ $order->order_code }}</span>
                                            <span style="font-size: 12px; color: #999; margin-top: 4px;">{{ $order->created_at->format('M d, Y • h:i A') }}</span>
                                        </div>
                                        <div style="text-align: right;">
                                            <span style="font-weight: 700; color: #27AE60; font-size: 18px; display: block;">₱{{ number_format($order->total_amount, 2) }}</span>
                                            <span style="font-size: 11px; font-weight: 600; margin-top: 6px; padding: 5px 10px; border-radius: 4px; display: inline-block; {{ $order->status === 'delivered' ? 'background: #D4EDDA; color: #155724;' : 'background: #FFF3CD; color: #856404;' }}">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Order Items -->
                                @if($items && count($items) > 0)
                                    <div style="background: #F9F9F9; border-radius: 8px; border-left: 4px solid #27AE60; overflow: hidden;">
                                        @foreach($items as $index => $item)
                                            <div style="display: flex; justify-content: space-between; align-items: center; padding: 12px 16px; {{ $index !== count($items) - 1 ? 'border-bottom: 1px solid #E8E8E8;' : '' }}">
                                                <div style="flex: 1;">
                                                    <span style="font-weight: 600; color: #1a1a1a; display: block; margin-bottom: 4px;">{{ $item['name'] }}</span>
                                                    <span style="font-size: 12px; color: #999;">{{ $item['quantity'] }} <i class="fas fa-times" style="font-size: 10px;"></i> ₱{{ number_format($item['price'], 2) }}</span>
                                                </div>
                                                <span style="font-weight: 700; color: #1a1a1a; white-space: nowrap; margin-left: 16px;">₱{{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Modal Footer -->
                <div style="background: #FAFAFA; border-top: 1px solid #E0E0E0; padding: 16px 24px; display: flex; justify-content: flex-end; gap: 12px; flex-shrink: 0;">
                    <button onclick="closeDiningModal()" style="padding: 10px 24px; background: #27AE60; color: white; border: none; border-radius: 6px; font-weight: 700; cursor: pointer; transition: all 0.3s ease; font-size: 14px;" onmouseover="this.style.background='#229954'" onmouseout="this.style.background='#27AE60'">
                        Close
                    </button>
                </div>
            </div>
        </div>

        <script>
            function openDiningModal() {
                const modal = document.getElementById('diningModal');
                modal.style.display = 'flex';
                document.body.style.overflow = 'hidden';
            }

            function closeDiningModal() {
                const modal = document.getElementById('diningModal');
                modal.style.display = 'none';
                document.body.style.overflow = 'auto';
            }

            // Close modal when clicking outside
            document.getElementById('diningModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeDiningModal();
                }
            });

            // Close modal with Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && document.getElementById('diningModal').style.display === 'flex') {
                    closeDiningModal();
                }
            });
        </script>
    @endif

    <!-- Timeline -->
    <div class="card" style="margin-bottom: 30px;">
        <div class="card-header" style="padding-bottom: 15px; margin-bottom: 15px; border-bottom: 1px solid #eee;">
            <i class="fas fa-history" style="color: var(--ocean-blue); margin-right: 8px;"></i>Timeline
        </div>
        <div class="card-body" style="padding: 0;">
            <div style="border-left: 3px solid var(--ocean-blue); padding-left: 20px;">
                <div style="margin-bottom: 25px;">
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                        <span style="width: 12px; height: 12px; border-radius: 50%; background: var(--ocean-blue); margin-left: -27px;"></span>
                        <strong style="color: var(--ocean-blue); font-size: 14px; text-transform: uppercase;">Created</strong>
                    </div>
                    <p style="color: #666; font-size: 13px;">{{ $reservation->created_at->format('M d, Y • h:i A') }}</p>
                </div>

                @if($reservation->status !== 'reserved')
                    <div style="margin-bottom: 25px;">
                        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                            <span style="width: 12px; height: 12px; border-radius: 50%; background: var(--aqua-green); margin-left: -27px;"></span>
                            <strong style="color: var(--aqua-green); font-size: 14px; text-transform: uppercase;">{{ ucfirst(str_replace('_', ' ', $reservation->status)) }}</strong>
                        </div>
                        <p style="color: #666; font-size: 13px;">{{ $reservation->updated_at->format('M d, Y • h:i A') }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div style="margin-top: 30px; padding-bottom: 30px;">
        <button onclick="window.print()" class="print-receipt-btn">
            <i class="fas fa-print"></i> Print Receipt
        </button>
    </div>

    <!-- Receipt for Printing -->
    <div id="receipt-content" style="display: none; font-family: 'Segoe UI', Arial, sans-serif; width: 80mm; margin: 0; padding: 0; background: white; color: #1a1a1a;">
        <!-- Header with Logo -->
        <div style="text-align: center; padding: 16px 12px; background: linear-gradient(135deg, #0E6BA8 0%, #0a4a7d 100%); color: white; position: relative;">
            <!-- Logo/Icon -->
            <div style="font-size: 32px; margin-bottom: 8px;">🏖️</div>
            <div style="font-size: 16px; font-weight: 900; letter-spacing: 1px; margin-bottom: 4px;">KOSTAL BEACH</div>
            <div style="font-size: 11px; font-weight: 500; opacity: 0.95;">Resort & Hotel Management</div>
            <div style="font-size: 9px; margin-top: 6px; opacity: 0.85;">Reservation Receipt</div>
        </div>

        <div style="height: 2px; background: linear-gradient(90deg, #0E6BA8, transparent); margin: 0;"></div>

        <!-- Receipt Info & Timestamps -->
        <div style="padding: 12px; background: #f9f9f9; border-bottom: 1px solid #e0e0e0;">
            <table style="width: 100%; font-size: 10px; line-height: 1.6;">
                <tr>
                    <td style="padding: 3px 0;"><strong>Receipt #</strong></td>
                    <td style="padding: 3px 0; text-align: right;">{{ $reservation->reservation_code }}</td>
                </tr>
                <tr>
                    <td style="padding: 3px 0;"><strong>Date</strong></td>
                    <td style="padding: 3px 0; text-align: right;">{{ now()->format('M d, Y') }}</td>
                </tr>
                <tr>
                    <td style="padding: 3px 0;"><strong>Time</strong></td>
                    <td style="padding: 3px 0; text-align: right;">{{ now()->format('h:i A') }}</td>
                </tr>
            </table>
        </div>

        <!-- Guest & Room Info Section -->
        <div style="padding: 12px; border-bottom: 2px solid #0E6BA8;">
            <div style="margin-bottom: 10px;">
                <div style="font-size: 9px; font-weight: 700; color: #0E6BA8; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">Guest Information</div>
                <div style="font-size: 11px; font-weight: 600;">{{ $reservation->guest_first_name }} {{ $reservation->guest_last_name }}</div>
                <div style="font-size: 10px; color: #666; margin-top: 2px;">{{ $reservation->guest_phone }}</div>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; font-size: 10px;">
                <div>
                    <div style="font-weight: 700; color: #0E6BA8; margin-bottom: 2px;">Room #</div>
                    <div style="font-size: 12px; font-weight: 700;">{{ $reservation->room->room_number }}</div>
                </div>
                <div>
                    <div style="font-weight: 700; color: #0E6BA8; margin-bottom: 2px;">Type</div>
                    <div style="font-size: 11px;">{{ $reservation->room->roomType->name }}</div>
                </div>
            </div>
            
            <div style="margin-top: 8px; padding-top: 8px; border-top: 1px dashed #ddd; font-size: 10px;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                    <span>Guests:</span>
                    <span style="font-weight: 600;">{{ $reservation->number_of_guests }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                    <span>Check-in:</span>
                    <span style="font-weight: 600;">{{ $reservation->check_in->format('M d, h:i A') }}</span>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span>Check-out:</span>
                    <span style="font-weight: 600;">{{ $reservation->check_out->format('M d, h:i A') }}</span>
                </div>
            </div>
        </div>

        <!-- Room Charges Section -->
        <div style="padding: 12px; border-bottom: 2px solid #0E6BA8;">
            <div style="font-size: 9px; font-weight: 700; color: #0E6BA8; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">Room Charges</div>
            
            <table style="width: 100%; font-size: 10px; line-height: 1.8; margin-bottom: 6px;">
                <tr style="border-bottom: 1px dashed #ddd;">
                    <td style="padding: 4px 0;">Rate/Night</td>
                    <td style="padding: 4px 0; text-align: right;">₱{{ number_format($perNight, 2) }}</td>
                </tr>
                <tr style="border-bottom: 1px dashed #ddd;">
                    <td style="padding: 4px 0;">Nights</td>
                    <td style="padding: 4px 0; text-align: right; font-weight: 600;">{{ $nights }}</td>
                </tr>
                <tr style="border-bottom: 1px dashed #ddd; font-weight: 600;">
                    <td style="padding: 4px 0;">Room Subtotal</td>
                    <td style="padding: 4px 0; text-align: right;">₱{{ number_format($reservation->room_rate, 2) }}</td>
                </tr>
                
                @if($reservation->extra_persons > 0)
                    <tr style="border-bottom: 1px dashed #ddd;">
                        <td style="padding: 4px 0;">Extra Guests ({{ $reservation->extra_persons }})</td>
                        <td style="padding: 4px 0; text-align: right;">₱{{ number_format($reservation->extra_person_charge, 2) }}</td>
                    </tr>
                @endif
            </table>

            @if($reservation->addOns->count() > 0)
                <div style="margin-top: 8px; padding-top: 8px; border-top: 2px solid #e0e0e0;">
                    <div style="font-size: 9px; font-weight: 700; color: #333; text-transform: uppercase; margin-bottom: 6px;">Add-ons</div>
                    <table style="width: 100%; font-size: 10px;">
                        @foreach($reservation->addOns as $addon)
                            <tr style="border-bottom: 1px dotted #ddd;">
                                <td style="padding: 3px 0;">{{ $addon->name }}</td>
                                <td style="padding: 3px 0; text-align: right; font-weight: 600;">₱{{ number_format($addon->pivot->price * $addon->pivot->quantity, 2) }}</td>
                            </tr>
                        @endforeach
                    </table>
                </div>
            @endif

            <div style="margin-top: 8px; padding-top: 8px; border-top: 2px solid #0E6BA8;">
                <div style="display: flex; justify-content: space-between; font-size: 11px; font-weight: 700;">
                    <span>ROOM TOTAL</span>
                    <span style="color: #0E6BA8;">₱{{ number_format($reservation->total_amount, 2) }}</span>
                </div>
            </div>
        </div>

             <!-- Dining Orders Section -->
             @if($diningTotal > 0)
             <div style="padding: 12px; border-bottom: 2px solid #0E6BA8;">
                 <div style="font-size: 9px; font-weight: 700; color: #0E6BA8; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">Dining Orders</div>
                 
                 @foreach($reservation->diningOrders as $order)
                     @php
                         $items = json_decode($order->items_json, true);
                     @endphp
                     @if($items && count($items) > 0)
                         <table style="width: 100%; font-size: 10px; margin-bottom: 8px;">
                             @foreach($items as $item)
                                 <tr style="border-bottom: 1px dotted #ddd;">
                                     <td style="padding: 3px 0; flex: 1;">{{ $item['name'] }}</td>
                                     <td style="padding: 3px 0; text-align: center; width: 30px; font-weight: 600;">x{{ $item['quantity'] }}</td>
                                     <td style="padding: 3px 0; text-align: right; width: 60px; font-weight: 600;">₱{{ number_format($item['price'] * $item['quantity'], 2) }}</td>
                                 </tr>
                             @endforeach
                         </table>
                     @endif
                 @endforeach
                 
                 <div style="display: flex; justify-content: space-between; font-size: 11px; font-weight: 700; margin-top: 8px; padding-top: 8px; border-top: 2px solid #0E6BA8;">
                     <span>DINING SUBTOTAL</span>
                     <span style="color: #0E6BA8;">₱{{ number_format($diningTotal, 2) }}</span>
                 </div>
             </div>
             @endif

             <!-- GRAND TOTAL Section -->
             <div style="padding: 14px; background: linear-gradient(135deg, #0E6BA8 0%, #0a4a7d 100%); color: white; text-align: center; margin-bottom: 0;">
                 <div style="font-size: 10px; font-weight: 600; opacity: 0.95; margin-bottom: 6px;">GRAND TOTAL</div>
                 <div style="font-size: 18px; font-weight: 900; letter-spacing: 0.5px;">₱{{ number_format($totalAllCharges, 2) }}</div>
             </div>

             <!-- Payment Info -->
             <div style="padding: 12px; border-bottom: 2px solid #0E6BA8;">
                 <div style="font-size: 9px; font-weight: 700; color: #0E6BA8; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">Payment Summary</div>
                 
                 <table style="width: 100%; font-size: 10px; line-height: 1.8;">
                     <tr style="border-bottom: 1px dashed #ddd;">
                         <td style="padding: 4px 0;">Initial Down Payment</td>
                         <td style="padding: 4px 0; text-align: right; font-weight: 600;">₱{{ number_format($reservation->downpayment, 2) }}</td>
                     </tr>

                     @php
                         $receiptAdditionalPayments = $totalAmountPaid - $reservation->downpayment;
                     @endphp
                     @if($receiptAdditionalPayments > 0)
                         <tr style="border-bottom: 1px dashed #ddd;">
                             <td style="padding: 4px 0;">Additional Payments</td>
                             <td style="padding: 4px 0; text-align: right; font-weight: 600;">₱{{ number_format($receiptAdditionalPayments, 2) }}</td>
                         </tr>
                     @endif

                     <tr style="border-bottom: 2px solid #0E6BA8; font-weight: 700;">
                         <td style="padding: 6px 0;">TOTAL PAID</td>
                         <td style="padding: 6px 0; text-align: right; color: #0E6BA8;">₱{{ number_format($totalAmountPaid, 2) }}</td>
                     </tr>

                     <tr style="border-bottom: 1px dashed #ddd;">
                         <td style="padding: 4px 0;">Balance Due</td>
                         <td style="padding: 4px 0; text-align: right; font-weight: 600; color: @if($totalBalanceDue > 0) #e74c3c @else #27ae60 @endif">₱{{ number_format($totalBalanceDue, 2) }}</td>
                     </tr>

                     <tr>
                         <td style="padding: 4px 0;">Payment Method</td>
                         <td style="padding: 4px 0; text-align: right; font-weight: 600;">{{ ucfirst($reservation->payment_method) }}</td>
                     </tr>
                 </table>
             </div>

             <!-- Footer -->
             <div style="text-align: center; padding: 14px 12px; background: #f9f9f9; border-top: 2px solid #0E6BA8;">
                 <div style="font-size: 11px; font-weight: 700; color: #0E6BA8; margin-bottom: 6px;">THANK YOU!</div>
                 <div style="font-size: 9px; color: #666; line-height: 1.6; margin-bottom: 8px;">We appreciate your stay and look forward<br/>to welcoming you back soon.</div>
                 <div style="border-top: 1px dashed #ddd; padding-top: 8px; font-size: 9px; color: #999;">
                     {{ now()->format('M d, Y • h:i A') }}
                 </div>
             </div>
    </div>

    <script>
        function printReceipt() {
            var originalContent = document.body.innerHTML;
            var receipt = document.getElementById('receipt-content').innerHTML;
            
            document.body.innerHTML = receipt;
            
            setTimeout(function() {
                window.print();
                document.body.innerHTML = originalContent;
                location.reload();
            }, 100);
        }
        
        // Change button onclick
        document.querySelector('.print-receipt-btn').onclick = function(e) {
            e.preventDefault();
            printReceipt();
        };
    </script>
@endsection
