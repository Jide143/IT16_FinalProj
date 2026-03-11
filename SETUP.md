# Kostal Beach Management System - SETUP GUIDE

## Overview
Complete resort management system for Kostal Beach Resort with full UI/UX design for Admin and Staff roles. Built with Laravel 12, Tailwind CSS, and Chart.js.

## System Requirements
- PHP 8.2+
- Laravel 12
- MySQL/SQLite Database
- Node.js & NPM

## Installation Steps

### 1. Environment Setup
```bash
cd c:/laragon/www/KostalBeach-ManagementSystem
cp .env.example .env
```

### 2. Configure Database
Edit `.env` file:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kostal_beach
DB_USERNAME=root
DB_PASSWORD=
```

Or for SQLite (default in Laravel):
```
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

### 3. Install Dependencies
```bash
composer install
npm install
```

### 4. Generate Application Key
```bash
php artisan key:generate
```

### 5. Run Migrations & Seeders
```bash
php artisan migrate
php artisan db:seed
```

This will create:
- Database tables for all modules
- Demo users (admin@kostal.com, staff@kostal.com - both use password: "password")
- Sample room types (Single, Double, Family, Kubo)
- Sample rooms (101-301, Kubo)
- Sample menu items across all categories

### 6. Build Frontend Assets
```bash
npm run dev
# For production: npm run build
```

### 7. Start Development Server
```bash
php artisan serve
```

Access the application at: `http://localhost:8000`

---

## Login Credentials

### Admin Account
- Email: `admin@kostal.com`
- Password: `password`
- Role: Admin (Full Access)

### Staff Account
- Email: `staff@kostal.com`
- Password: `password`
- Role: Staff (Limited Access)

---

## System Architecture

### Database Models
1. **Users** - Admin & Staff accounts
2. **RoomTypes** - Single, Double, Family, Kubo
3. **Rooms** - Individual rooms with status tracking
4. **Reservations** - Guest bookings with payment details
5. **MenuItems** - Dining menu with categories
6. **DiningOrders** - Food orders linked to reservations
7. **MaintenanceRequests** - Cleaning, repairs, maintenance
8. **FinancialRecords** - Income & expense tracking
9. **ActivityLogs** - Staff action audit trail

### Routes Structure
- **Authentication** - Login/Logout
- **Admin Dashboard** - Analytics & overview
- **Staff Dashboard** - Quick actions & pending tasks
- **Reservations** - CRUD operations, Check-in/out
- **Rooms** - Management & status tracking
- **Dining** - Order management with kitchen view
- **Maintenance** - Request tracking & assignment
- **Financial** - Daily, Weekly, Monthly, Yearly reports
- **Settings** - User, Room Type, and Menu management
- **API** - Available rooms endpoint

### Frontend Features
- Responsive design (1920×1080 optimal)
- Ocean blue, aqua green, white color scheme
- Modern card-based layouts
- Interactive tables with pagination
- Status badges with color coding
- Charts (Chart.js) for financial data
- Form validation & error handling
- Activity logging on all operations
- Print functionality for receipts/reports

---

## Key Features by Module

### 1. Reservations Module
- Create reservations with auto-calculation of charges
- Guest information capture (11-digit phone validation)
- Room type & room selection
- Down payment tracking (Cash/GCash)
- Check-in/Check-out functionality
- Reservation timeline & status tracking
- PDF receipt generation

### 2. Rooms Management
- Visual room status grid
- Room type pricing configuration
- Occupancy status tracking
- Floor organization
- Room maintenance notes

### 3. Dining & Food Orders
- Menu categorization (Filipino, Seafood, Grilled, Snacks, Drinks, Group, Buffet)
- Dynamic item selection with quantity
- Auto-total calculation
- Order status workflow (Pending → Preparing → Delivered)
- Kitchen view for order management
- Walk-in & reservation-linked orders

### 4. Housekeeping & Maintenance
- Priority-based request management (Low, Medium, High, Urgent)
- Request type classification
- Staff assignment
- Status tracking (Pending → In Progress → Completed)
- Request history per room

### 5. Financial Management
- Daily, Weekly, Monthly, Yearly reports
- Income vs. Expense tracking
- Category-based income breakdown
- Net profit calculation
- Automatic transaction logging from reservations & orders
- PDF export capability

### 6. Settings & Administration
- User account management (Create, Edit, Deactivate)
- Role-based access control (Admin, Staff)
- Room type pricing setup
- Menu item management
- System activity audit trail
- Comprehensive logging of all actions

---

## File Structure

```
app/
├── Http/
│   └── Controllers/
│       ├── AuthController.php
│       ├── DashboardController.php
│       ├── ReservationController.php
│       ├── RoomController.php
│       ├── DiningOrderController.php
│       ├── MaintenanceController.php
│       ├── MenuController.php
│       ├── FinancialController.php
│       ├── SettingsController.php
│       └── ApiController.php
└── Models/
    ├── User.php
    ├── RoomType.php
    ├── Room.php
    ├── Reservation.php
    ├── MenuItem.php
    ├── DiningOrder.php
    ├── MaintenanceRequest.php
    ├── FinancialRecord.php
    └── ActivityLog.php

database/
├── migrations/
│   ├── *_create_users_table.php
│   ├── *_create_room_types_table.php
│   ├── *_create_rooms_table.php
│   ├── *_create_reservations_table.php
│   ├── *_create_menu_items_table.php
│   ├── *_create_dining_orders_table.php
│   ├── *_create_maintenance_requests_table.php
│   ├── *_create_financial_records_table.php
│   └── *_create_activity_logs_table.php
└── seeders/
    └── DatabaseSeeder.php

resources/views/
├── layout.blade.php
├── auth/
│   └── login.blade.php
├── admin/
│   └── dashboard.blade.php
├── staff/
│   └── dashboard.blade.php
├── reservations/
│   ├── index.blade.php
│   ├── create.blade.php
│   ├── show.blade.php
│   └── edit.blade.php
├── rooms/
├── dining/
├── maintenance/
├── financial/
├── menu/
└── settings/
```

---

## Color Palette

```
Primary: Ocean Blue (#0E6BA8)
Secondary: Aqua Green (#07C4A8)
Background: Light Gray (#F4F4F4)
Text: Dark Gray (#1A1A1A)
White: #FFFFFF

Status Colors:
- Available: Green (Aqua Green)
- Reserved: Blue (Ocean Blue)
- Occupied: Red (#E74C3C)
- Cleaning: Yellow (#F39C12)
- Maintenance: Purple (#9B59B6)
```

---

## Navigation Structure

### Admin Sidebar Menu
- Dashboard
- Reservations
- Rooms
- Dining Orders
- Housekeeping
- Reports & Analytics
- Staff Activity
- Settings
- Logout

### Staff Sidebar Menu
- Dashboard
- Reservations
- Dining Orders
- Maintenance
- Logout

---

## Usage Tips

1. **Creating a Reservation**
   - Select room type first to filter available rooms
   - Check-out date must be after check-in
   - System auto-calculates charges based on nights & extra persons
   - Phone number must follow 09XXXXXXXXX format

2. **Managing Dining Orders**
   - Link to guest reservation for payment integration
   - Multiple items can be selected
   - Status progresses: Pending → Preparing → Delivered
   - Delivered orders auto-record as income

3. **Maintenance Requests**
   - Priority affects handling urgency
   - Assign to staff for tracking
   - Marks room as "maintenance" until completion
   - Automatic room status revert to "available" on completion

4. **Financial Reports**
   - Automatically aggregated from transactions
   - Category breakdown for analysis
   - Export-ready format

---

## API Endpoints

### Authentication
- `POST /login` - User login

### Public API
- `GET /api/available-rooms/{roomTypeId}` - Get available rooms by type

### Dashboard
- `GET /admin/dashboard` - Admin dashboard
- `GET /staff/dashboard` - Staff dashboard

### Reservations
- `GET /reservations` - List all reservations
- `GET /reservations/create` - Create form
- `POST /reservations` - Store new reservation
- `GET /reservations/{id}` - View details
- `GET /reservations/{id}/edit` - Edit form
- `PUT /reservations/{id}` - Update reservation
- `DELETE /reservations/{id}` - Delete reservation
- `POST /reservations/{id}/check-in` - Check in guest
- `POST /reservations/{id}/check-out` - Check out guest

*(Similar CRUD endpoints for Rooms, Dining, Maintenance, Menu)*

---

## Troubleshooting

### Database Connection Issues
```bash
# Check .env file configuration
# Create database if using MySQL:
# mysql -u root -p
# CREATE DATABASE kostal_beach;
```

### Migration Errors
```bash
# Reset database (WARNING: Deletes all data)
php artisan migrate:fresh --seed
```

### Asset Compilation
```bash
npm install
npm run dev
```

### Seeder Not Running
```bash
# Run specific seeder
php artisan db:seed --class=DatabaseSeeder
```

---

## Support & Maintenance

For issues or feature requests:
1. Check Laravel documentation: https://laravel.com/docs
2. Verify all migrations ran successfully
3. Check browser console for JavaScript errors
4. Review activity logs in Settings for audit trail

---

## License
This system is developed for Kostal Beach Resort. Internal use only.

**Created:** December 2024
**System Version:** 1.0
**Framework:** Laravel 12
