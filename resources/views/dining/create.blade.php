@extends('layout')

@section('title', 'New Dining Order')
@section('page-title', 'Create Dining Order')

@section('content')
    <style>
        .dining-wrapper {
            display: grid;
            grid-template-columns: 1fr 380px;
            gap: 20px;
            max-width: 1600px;
        }

        /* Menu Section */
        .menu-section {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .section-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: var(--shadow);
        }

        .section-header {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 16px;
            color: var(--dark-gray);
        }

        /* Form Elements */
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-label {
            font-size: 12px;
            font-weight: 600;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-input {
            padding: 10px 12px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            color: var(--dark-gray);
            transition: all 0.2s ease;
        }

        .form-input:hover {
            border-color: var(--ocean-blue);
            background-color: #fafafa;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--ocean-blue);
            box-shadow: 0 0 0 3px rgba(14, 107, 168, 0.1);
        }

        /* Categories */
        .categories-bar {
            display: flex;
            gap: 8px;
            overflow-x: auto;
            padding-bottom: 8px;
            margin-bottom: 0;
        }

        .categories-bar::-webkit-scrollbar {
            height: 4px;
        }

        .categories-bar::-webkit-scrollbar-thumb {
            background: #ddd;
            border-radius: 4px;
        }

        .category-btn {
            padding: 8px 14px;
            border: 1.5px solid #e0e0e0;
            background: white;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            color: #666;
            white-space: nowrap;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .category-btn:hover {
            border-color: var(--ocean-blue);
            color: var(--ocean-blue);
            background-color: #f0f7ff;
        }

        .category-btn.active {
            background: linear-gradient(135deg, var(--ocean-blue) 0%, #0a5a8f 100%);
            color: white;
            border-color: var(--ocean-blue);
            box-shadow: 0 4px 12px rgba(14, 107, 168, 0.3);
        }

        .category-btn i {
            font-size: 14px;
        }

        /* Menu Grid */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 12px;
            margin-bottom: 0;
        }

        .menu-card {
            background: white;
            border: 2px solid #f0f0f0;
            border-radius: 8px;
            padding: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .menu-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--ocean-blue), var(--aqua-green));
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s ease;
        }

        .menu-card:hover {
            border-color: var(--ocean-blue);
            box-shadow: 0 6px 16px rgba(14, 107, 168, 0.12);
            transform: translateY(-4px);
        }

        .menu-card:hover::before {
            transform: scaleX(1);
        }

        .menu-card.selected {
            background: linear-gradient(135deg, #f0f7ff 0%, #f0fef9 100%);
            border-color: var(--ocean-blue);
            box-shadow: 0 0 0 3px rgba(14, 107, 168, 0.08);
        }

        .item-name {
            font-weight: 700;
            font-size: 12px;
            color: var(--dark-gray);
            margin-bottom: 6px;
            line-height: 1.3;
            flex-grow: 1;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .item-price {
            font-size: 16px;
            font-weight: 800;
            color: var(--ocean-blue);
            margin-bottom: 10px;
        }

        .qty-box {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 2px;
            background: #f8f8f8;
            border-radius: 6px;
            padding: 4px;
        }

        .qty-btn {
            width: 26px;
            height: 26px;
            border: 1px solid #ddd;
            background: white;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 700;
            color: var(--dark-gray);
            transition: all 0.15s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }

        .qty-btn:hover {
            background: var(--ocean-blue);
            color: white;
            border-color: var(--ocean-blue);
        }

        .qty-input {
            width: 32px;
            text-align: center;
            border: none;
            background: transparent;
            font-weight: 700;
            color: var(--dark-gray);
            font-size: 12px;
        }

        /* Notes Section */
        textarea {
            padding: 10px 12px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            font-size: 13px;
            font-family: inherit;
            color: var(--dark-gray);
            resize: vertical;
            min-height: 80px;
            transition: all 0.2s ease;
        }

        textarea:focus {
            outline: none;
            border-color: var(--ocean-blue);
            box-shadow: 0 0 0 3px rgba(14, 107, 168, 0.1);
        }

        /* Action Buttons */
        .button-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 16px;
            padding-top: 16px;
            border-top: 1px solid #f0f0f0;
        }

        .btn {
            padding: 10px 16px;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--ocean-blue) 0%, #0a5a8f 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(14, 107, 168, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(14, 107, 168, 0.4);
        }

        .btn-secondary {
            background: white;
            color: var(--ocean-blue);
            border: 1.5px solid var(--ocean-blue);
        }

        .btn-secondary:hover {
            background: #f0f7ff;
        }

        /* Sidebar */
        .sidebar-cards {
            display: flex;
            flex-direction: column;
            gap: 14px;
            height: fit-content;
            position: sticky;
            top: 20px;
        }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 16px;
            box-shadow: var(--shadow);
            text-align: center;
        }

        .stat-label {
            font-size: 11px;
            font-weight: 700;
            color: #999;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        .stat-value {
            font-size: 32px;
            font-weight: 800;
            color: var(--ocean-blue);
        }

        .stat-card:nth-child(2) .stat-value {
            background: linear-gradient(135deg, var(--aqua-green), #059669);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Order Summary */
        .order-card {
            background: white;
            border-radius: 12px;
            box-shadow: var(--shadow);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            min-height: 450px;
        }

        .order-header {
            background: linear-gradient(135deg, var(--ocean-blue) 0%, #0a5a8f 100%);
            color: white;
            padding: 14px 16px;
            font-weight: 700;
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .order-items-list {
            padding: 12px;
            overflow-y: auto;
            flex: 1;
        }

        .order-items-list::-webkit-scrollbar {
            width: 5px;
        }

        .order-items-list::-webkit-scrollbar-track {
            background: #f9f9f9;
        }

        .order-items-list::-webkit-scrollbar-thumb {
            background: #ddd;
            border-radius: 3px;
        }

        .empty-msg {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
            color: #ccc;
            gap: 8px;
            text-align: center;
        }

        .empty-msg i {
            font-size: 40px;
        }

        .empty-msg p {
            font-size: 12px;
            margin: 0;
        }

        .order-row {
            background: #f9f9f9;
            border-radius: 6px;
            padding: 10px;
            margin-bottom: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-left: 3px solid var(--ocean-blue);
            transition: all 0.2s ease;
        }

        .order-row:hover {
            background: #f0f7ff;
        }

        .order-info {
            flex: 1;
        }

        .order-name {
            font-weight: 700;
            font-size: 12px;
            color: var(--dark-gray);
            margin-bottom: 2px;
        }

        .order-calc {
            font-size: 11px;
            color: #999;
        }

        .order-amount {
            font-weight: 700;
            color: var(--ocean-blue);
            margin: 0 10px;
            min-width: 60px;
            text-align: right;
            font-size: 12px;
        }

        .btn-delete {
            background: #fee;
            color: #ef4444;
            border: none;
            width: 26px;
            height: 26px;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
        }

        .btn-delete:hover {
            background: #ef4444;
            color: white;
        }

        /* Payment Card */
        #paymentDetailsCard {
            background: linear-gradient(135deg, #fef3c7, #fef08a);
            border: 1px solid #fcd34d;
        }

        #paymentDetailsCard .order-header {
            background: linear-gradient(135deg, #f59e0b, #d97706);
        }

        .payment-content {
            padding: 12px;
            font-size: 11px;
            color: #78350f;
        }

        .payment-note {
            background: white;
            border-left: 3px solid #f59e0b;
            padding: 8px 10px;
            border-radius: 4px;
            margin-top: 8px;
            font-size: 10px;
        }

        .payment-note-label {
            font-weight: 700;
            color: #999;
            text-transform: uppercase;
            margin-bottom: 2px;
        }

        .payment-note-text {
            color: var(--dark-gray);
        }

        /* No items message */
        .no-items {
            grid-column: 1/-1;
            text-align: center;
            padding: 30px 20px;
            color: #999;
        }

        .no-items i {
            font-size: 36px;
            color: #ddd;
            display: block;
            margin-bottom: 10px;
        }

        /* Responsive */
        @media (max-width: 1300px) {
            .dining-wrapper {
                grid-template-columns: 1fr;
            }

            .sidebar-cards {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                position: static;
                top: auto;
            }

            .order-card {
                grid-column: 1/-1;
            }
        }

        @media (max-width: 768px) {
            .menu-grid {
                grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            }

            .button-row {
                grid-template-columns: 1fr;
            }

            .stat-value {
                font-size: 24px;
            }
        }
    </style>

    <div class="dining-wrapper">
        <!-- Main Content -->
        <div class="menu-section">
            <!-- Header & Guest Selection -->
            <div class="section-card">
                <h2 class="section-header">Create Dining Order</h2>
                <form action="{{ route('dining.store') }}" method="POST" id="orderForm">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Select Guest or Walk-in</label>
                        <select id="reservation_id" name="reservation_id" class="form-input" onchange="loadPaymentDetails(this.selectedIndex)">
                            <option value="">Walk-in Order</option>
                            @forelse($reservations->sortBy(function($res) { return (int)$res->room->room_number; }) as $res)
                                <option value="{{ $res->id }}" data-downpayment="{{ $res->downpayment ?? 0 }}" data-payment-method="{{ $res->payment_method ?? 'N/A' }}">
                                    {{ $res->guest_first_name }} {{ $res->guest_last_name }} - Room {{ $res->room->room_number }}
                                </option>
                            @empty
                                <option value="" disabled>No checked-in guests</option>
                            @endforelse
                        </select>
                    </div>
                </form>
            </div>

            <!-- Categories -->
            <div class="section-card">
                <h3 class="section-header">Categories</h3>
                <div class="categories-bar">
                    <button type="button" class="category-btn active" onclick="filterCategory('Filipino meals')">
                        <i class="fas fa-utensils"></i> Filipino
                    </button>
                    <button type="button" class="category-btn" onclick="filterCategory('Seafood')">
                        <i class="fas fa-shrimp"></i> Seafood
                    </button>
                    <button type="button" class="category-btn" onclick="filterCategory('Grilled meals')">
                        <i class="fas fa-fire"></i> Grilled
                    </button>
                    <button type="button" class="category-btn" onclick="filterCategory('Snacks')">
                        <i class="fas fa-cookie"></i> Snacks
                    </button>
                    <button type="button" class="category-btn" onclick="filterCategory('Drinks')">
                        <i class="fas fa-glass-water"></i> Drinks
                    </button>
                    <button type="button" class="category-btn" onclick="filterCategory('Group meals')">
                        <i class="fas fa-users"></i> Group
                    </button>
                    <button type="button" class="category-btn" onclick="filterCategory('Buffet')">
                        <i class="fas fa-plate-wheat"></i> Buffet
                    </button>
                </div>
            </div>

            <!-- Menu Items -->
            <div class="section-card">
                <h3 class="section-header">Available Items</h3>
                <div class="menu-grid" id="menuList">
                    @forelse($menuItems as $item)
                        <div class="menu-card" data-category="{{ $item->category }}" onclick="toggleItem(this, {{ $item->id }}, '{{ $item->name }}', {{ $item->price }})">
                            <div class="item-name">{{ $item->name }}</div>
                            <div class="item-price">₱{{ number_format($item->price, 0) }}</div>
                            <div class="qty-box">
                                <button type="button" class="qty-btn" onclick="event.stopPropagation(); decreaseItem({{ $item->id }})">−</button>
                                <input type="number" id="qty_{{ $item->id }}" class="qty-input" min="0" value="0" readonly>
                                <button type="button" class="qty-btn" onclick="event.stopPropagation(); increaseItem({{ $item->id }}, '{{ $item->name }}', {{ $item->price }})">+</button>
                            </div>
                        </div>
                    @empty
                        <div class="no-items">
                            <i class="fas fa-inbox"></i>
                            <p>No menu items available</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Notes & Actions -->
            <div class="section-card">
                <h3 class="section-header">Special Instructions</h3>
                <div class="form-group" style="margin-bottom: 0;">
                    <textarea id="notes" name="notes" placeholder="Add any special requests or notes..."></textarea>
                </div>
                <div class="button-row">
                    <button type="submit" form="orderForm" class="btn btn-primary">
                        <i class="fas fa-check-circle"></i> Create Order
                    </button>
                    <a href="{{ route('dining.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times-circle"></i> Cancel
                    </a>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="sidebar-cards">
            <!-- Items Count -->
            <div class="stat-card">
                <div class="stat-label">Items Count</div>
                <div class="stat-value" id="itemsCount">0</div>
            </div>

            <!-- Total Amount -->
            <div class="stat-card">
                <div class="stat-label">Total Amount</div>
                <div class="stat-value" id="totalDisplay">₱0.00</div>
            </div>

            <!-- Payment Details (Walk-in) -->
            <div id="paymentDetailsCard" class="order-card" style="display: none;">
                <div class="order-header">
                    <i class="fas fa-credit-card"></i> Walk-in Payment
                </div>
                <div class="payment-content">
                    <p>No prior payment recorded.</p>
                    <div class="payment-note">
                        <div class="payment-note-label">Note</div>
                        <div class="payment-note-text">Payment collected at checkout.</div>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="order-card">
                <div class="order-header">
                    <i class="fas fa-shopping-cart"></i> Order Summary
                </div>
                <div class="order-items-list">
                    <div id="selectedItems">
                        <div class="empty-msg">
                            <i class="fas fa-inbox"></i>
                            <p>No items selected</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let selectedItems = {};
        let total = 0;

        function loadPaymentDetails(selectedIndex) {
            const paymentCard = document.getElementById('paymentDetailsCard');
            const selectElement = document.getElementById('reservation_id');
            const selectedOption = selectElement.options[selectedIndex];
            paymentCard.style.display = (!selectedOption.value || selectedIndex === 0) ? 'block' : 'none';
        }

        function addItem(id, name, price, qty) {
            qty = parseInt(qty) || 0;
            document.getElementById('qty_' + id).value = qty;
            if (qty > 0) {
                selectedItems[id] = { name, price, qty };
            } else {
                delete selectedItems[id];
            }
            updateOrder();
            updateMenuCards();
        }

        function increaseItem(id, name, price) {
            const input = document.getElementById('qty_' + id);
            addItem(id, name, price, parseInt(input.value) + 1);
        }

        function decreaseItem(id) {
            const input = document.getElementById('qty_' + id);
            const currentQty = parseInt(input.value);
            if (currentQty > 0) {
                const card = document.querySelector(`#qty_${id}`).closest('.menu-card');
                const name = card.querySelector('.item-name').textContent;
                const price = parseFloat(card.querySelector('.item-price').textContent.replace('₱', '').replace(',', ''));
                addItem(id, name, price, currentQty - 1);
            }
        }

        function toggleItem(cardElement, id, name, price) {
            const input = cardElement.querySelector('input');
            addItem(id, name, price, parseInt(input.value) + 1);
        }

        function updateMenuCards() {
            document.querySelectorAll('.menu-card').forEach(card => {
                const input = card.querySelector('input');
                card.classList.toggle('selected', parseInt(input.value) > 0);
            });
        }

        function updateOrder() {
            total = 0;
            let html = '';

            if (Object.keys(selectedItems).length === 0) {
                document.getElementById('selectedItems').innerHTML = '<div class="empty-msg"><i class="fas fa-inbox"></i><p>No items selected</p></div>';
                document.getElementById('itemsCount').textContent = '0';
                document.getElementById('totalDisplay').textContent = '₱0.00';
                return;
            }

            for (let id in selectedItems) {
                const item = selectedItems[id];
                const itemTotal = item.price * item.qty;
                total += itemTotal;
                html += `
                    <div class="order-row">
                        <div class="order-info">
                            <div class="order-name">${item.name}</div>
                            <div class="order-calc">₱${item.price.toFixed(2)} × ${item.qty}</div>
                        </div>
                        <div class="order-amount">₱${itemTotal.toFixed(2)}</div>
                        <button type="button" onclick="removeItem(${id})" class="btn-delete">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                `;
            }

            document.getElementById('selectedItems').innerHTML = html;
            document.getElementById('itemsCount').textContent = Object.keys(selectedItems).length;
            document.getElementById('totalDisplay').textContent = '₱' + total.toFixed(2);
        }

        function removeItem(id) {
            document.getElementById('qty_' + id).value = '0';
            delete selectedItems[id];
            updateOrder();
            updateMenuCards();
        }

        function filterCategory(cat) {
            const menuItems = document.querySelectorAll('.menu-card');
            document.querySelectorAll('.category-btn').forEach(btn => btn.classList.remove('active'));
            event.target.closest('button').classList.add('active');
            menuItems.forEach(item => {
                item.style.display = (item.getAttribute('data-category') === cat) ? 'block' : 'none';
            });
        }

        document.addEventListener('DOMContentLoaded', () => {
            filterCategory('Filipino meals');
        });

        document.getElementById('orderForm').addEventListener('submit', function(e) {
            let itemIndex = 0;
            for (let id in selectedItems) {
                const item = selectedItems[id];
                const idInput = document.createElement('input');
                idInput.type = 'hidden';
                idInput.name = `items[${itemIndex}][id]`;
                idInput.value = id;
                this.appendChild(idInput);

                const qtyInput = document.createElement('input');
                qtyInput.type = 'hidden';
                qtyInput.name = `items[${itemIndex}][quantity]`;
                qtyInput.value = item.qty;
                this.appendChild(qtyInput);
                itemIndex++;
            }

            if (Object.keys(selectedItems).length === 0) {
                e.preventDefault();
                alert('Please select at least one item');
                return false;
            }

            const notesInput = document.createElement('input');
            notesInput.type = 'hidden';
            notesInput.name = 'notes';
            notesInput.value = document.getElementById('notes').value;
            this.appendChild(notesInput);
        });
    </script>
@endsection
