<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OtpVerificationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\DiningOrderController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\FinancialController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\ArchiveController;
use App\Http\Controllers\ApiController;
use App\Http\Controllers\AddOnController;

// Public routes
Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('authenticate');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// OTP Verification routes (rate-limited to prevent brute-force)
Route::middleware(['throttle:10,1'])->group(function () {
    Route::get('/verify-otp', [OtpVerificationController::class, 'showForm'])->name('otp.show');
    Route::post('/verify-otp', [OtpVerificationController::class, 'verify'])->name('otp.verify');
    Route::post('/resend-otp', [OtpVerificationController::class, 'resend'])->name('otp.resend');
});

// API Routes
Route::get('/api/available-rooms/{roomTypeId}', [ApiController::class, 'getAvailableRooms']);
Route::get('/api/add-ons/active', [AddOnController::class, 'getActive']);
Route::get('/api/reservation/{reservationId}/add-ons', [ReservationController::class, 'getReservationAddOns']);

// Protected routes
Route::middleware('auth')->group(function () {
    // Admin Dashboard
    Route::get('/admin/dashboard', [DashboardController::class, 'adminDashboard'])
        ->name('admin.dashboard');

    // Staff Dashboard
    Route::get('/staff/dashboard', [DashboardController::class, 'staffDashboard'])
        ->name('staff.dashboard');

    // Reservations
     Route::prefix('reservations')->name('reservations.')->group(function () {
         Route::get('/', [ReservationController::class, 'index'])->name('index');
         Route::get('/create', [ReservationController::class, 'create'])->name('create');
         Route::post('/', [ReservationController::class, 'store'])->name('store');
         Route::get('/{reservation}', [ReservationController::class, 'show'])->name('show');
         Route::get('/{reservation}/edit', [ReservationController::class, 'edit'])->name('edit');
         Route::put('/{reservation}', [ReservationController::class, 'update'])->name('update');
         Route::delete('/{reservation}', [ReservationController::class, 'destroy'])->name('destroy');
         Route::post('/{reservation}/check-in', [ReservationController::class, 'checkIn'])->name('check-in');
         Route::post('/{reservation}/check-out', [ReservationController::class, 'checkOut'])->name('check-out');
         Route::post('/{reservation}/add-payment', [ReservationController::class, 'addPayment'])->name('addPayment');
         Route::post('/{reservation}/add-add-ons', [ReservationController::class, 'addAddOns'])->name('addAddOns');
         Route::delete('/{reservation}/add-ons/{addonId}', [ReservationController::class, 'removeAddOn'])->name('removeAddOn');
         Route::post('/{reservation}/extend-stay', [ReservationController::class, 'extendStay'])->name('extendStay');
         Route::post('/{reservation}/early-checkout', [ReservationController::class, 'earlyCheckout'])->name('earlyCheckout');
         Route::post('/{reservation}/change-room', [ReservationController::class, 'changeRoom'])->name('changeRoom');
         Route::post('/{reservation}/archive', [ArchiveController::class, 'archive'])->name('archive');
         Route::post('/{reservationId}/restore', [ReservationController::class, 'restore'])->name('restore');
     });

    // Rooms
    Route::prefix('rooms')->name('rooms.')->group(function () {
        Route::get('/', [RoomController::class, 'index'])->name('index');
        Route::get('/{room}', [RoomController::class, 'show'])->name('show');
        Route::get('/{room}/edit', [RoomController::class, 'edit'])->name('edit');
        Route::put('/{room}', [RoomController::class, 'update'])->name('update');
        Route::delete('/{room}', [RoomController::class, 'destroy'])->name('destroy');
    });

    // Dining Orders
    Route::prefix('dining')->name('dining.')->group(function () {
        Route::get('/', [DiningOrderController::class, 'index'])->name('index');
        Route::get('/create', [DiningOrderController::class, 'create'])->name('create');
        Route::post('/', [DiningOrderController::class, 'store'])->name('store');
        Route::get('/{order}', [DiningOrderController::class, 'show'])->name('show');
        Route::put('/{order}/status', [DiningOrderController::class, 'updateStatus'])->name('update-status');
        Route::post('/{order}/archive', [DiningOrderController::class, 'archive'])->name('archive');
        Route::delete('/{order}', [DiningOrderController::class, 'destroy'])->name('destroy');
    });

    // Maintenance Requests
    Route::prefix('maintenance')->name('maintenance.')->group(function () {
        Route::get('/', [MaintenanceController::class, 'index'])->name('index');
        Route::get('/create', [MaintenanceController::class, 'create'])->name('create');
        Route::post('/', [MaintenanceController::class, 'store'])->name('store');
        Route::get('/{maintenance}', [MaintenanceController::class, 'show'])->name('show');
        Route::get('/{maintenance}/edit', [MaintenanceController::class, 'edit'])->name('edit');
        Route::put('/{maintenance}', [MaintenanceController::class, 'update'])->name('update');
        Route::post('/{maintenance}/archive', [MaintenanceController::class, 'archive'])->name('archive');
        Route::delete('/{maintenance}', [MaintenanceController::class, 'destroy'])->name('destroy');
    });

    // Menu Management (Admin Only)
    Route::prefix('menu')->name('menu.')->group(function () {
        Route::get('/', [MenuController::class, 'index'])->name('index');
        Route::get('/create', [MenuController::class, 'create'])->name('create');
        Route::post('/', [MenuController::class, 'store'])->name('store');
        Route::get('/{menuItem}/edit', [MenuController::class, 'edit'])->name('edit');
        Route::put('/{menuItem}', [MenuController::class, 'update'])->name('update');
        Route::delete('/{menuItem}', [MenuController::class, 'destroy'])->name('destroy');
    });

    // Financial Management (Admin Only)
    Route::prefix('financial')->name('financial.')->group(function () {
        Route::get('/dashboard', [FinancialController::class, 'dashboard'])->name('dashboard');
        Route::get('/daily', [FinancialController::class, 'dailyReport'])->name('daily');
        Route::get('/print-daily', [FinancialController::class, 'printDailyReport'])->name('print-daily');
        Route::get('/weekly', [FinancialController::class, 'weeklyReport'])->name('weekly');
        Route::get('/monthly', [FinancialController::class, 'monthlyReport'])->name('monthly');
        Route::get('/yearly', [FinancialController::class, 'yearlyReport'])->name('yearly');
        Route::get('/category', [FinancialController::class, 'categoryReport'])->name('category');
        Route::post('/store', [FinancialController::class, 'store'])->name('store');
    });

    // Staff Profile (All authenticated users)
    Route::get('/profile', [SettingsController::class, 'staffProfile'])->name('settings.staff-profile');
    Route::put('/profile', [SettingsController::class, 'updateStaffProfile'])->name('settings.update-staff-profile');

    // Settings (Admin Only)
     Route::prefix('settings')->name('settings.')->group(function () {
         Route::get('/', [SettingsController::class, 'index'])->name('index');
        
        // User Management
        Route::get('/users/create', [SettingsController::class, 'createUser'])->name('create-user');
        Route::post('/users', [SettingsController::class, 'storeUser'])->name('store-user');
        Route::get('/users/{user}/edit', [SettingsController::class, 'editUser'])->name('edit-user');
        Route::put('/users/{user}', [SettingsController::class, 'updateUser'])->name('update-user');
        Route::delete('/users/{user}', [SettingsController::class, 'deleteUser'])->name('delete-user');

        // Change Password with 2FA
        Route::post('/users/{user}/change-password/initiate', [SettingsController::class, 'initiatePasswordChange'])->name('change-password.initiate');
        Route::get('/users/{user}/change-password/verify', [SettingsController::class, 'showPasswordChangeVerify'])->name('change-password.verify');
        Route::post('/users/{user}/change-password/confirm', [SettingsController::class, 'confirmPasswordChange'])->name('change-password.confirm');
        Route::post('/users/{user}/change-password/resend', [SettingsController::class, 'resendPasswordChangeOtp'])->name('change-password.resend');

        // Room Type Management
         Route::get('/room-types/create', [SettingsController::class, 'createRoomType'])->name('create-room-type');
         Route::post('/room-types', [SettingsController::class, 'storeRoomType'])->name('store-room-type');
         Route::get('/room-types/{roomType}/edit', [SettingsController::class, 'editRoomType'])->name('edit-room-type');
         Route::put('/room-types/{roomType}', [SettingsController::class, 'updateRoomType'])->name('update-room-type');
         Route::delete('/room-types/{roomType}', [SettingsController::class, 'deleteRoomType'])->name('delete-room-type');

         // Room Management (moved from Rooms module)
         Route::get('/rooms/create', [SettingsController::class, 'createRoom'])->name('create-room');
         Route::post('/rooms', [SettingsController::class, 'storeRoom'])->name('store-room');

        // Activity Logs
        Route::get('/activity-logs', [SettingsController::class, 'activityLogs'])->name('activity-logs');

        // Unified Archives
        Route::get('/archives', [ArchiveController::class, 'index'])->name('archives.index');
        Route::get('/archives/{archive}', [ArchiveController::class, 'show'])->name('archives.show');
        Route::delete('/archives/{archive}', [ArchiveController::class, 'destroy'])->name('archives.destroy');
        
        // Archived Dining Orders
        Route::get('/archives/dining/{archivedOrder}', [ArchiveController::class, 'showArchivedDiningOrder'])->name('archived-dining-orders.show');
        Route::delete('/archives/dining/{archivedOrder}', [ArchiveController::class, 'destroyArchivedDiningOrder'])->name('archived-dining-orders.destroy');
        
        // Archived Housekeeping
        Route::delete('/archives/housekeeping/{archivedHousekeeping}', [ArchiveController::class, 'destroyArchivedHousekeeping'])->name('archived-housekeeping.destroy');

        // Add-ons Management
        Route::get('/add-ons', [AddOnController::class, 'index'])->name('index-add-ons');
        Route::get('/add-ons/create', [AddOnController::class, 'create'])->name('create-add-ons');
        Route::post('/add-ons', [AddOnController::class, 'store'])->name('store-add-ons');
        Route::get('/add-ons/{addOn}/edit', [AddOnController::class, 'edit'])->name('edit-add-ons');
        Route::put('/add-ons/{addOn}', [AddOnController::class, 'update'])->name('update-add-ons');
        Route::delete('/add-ons/{addOn}', [AddOnController::class, 'destroy'])->name('destroy-add-ons');
    });
});
