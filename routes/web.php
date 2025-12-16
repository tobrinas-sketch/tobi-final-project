<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\ParkingSlotController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\ParkingAdminDashboardController;
use App\Http\Controllers\DriverDashboardController;
use App\Http\Controllers\SystemParameterController;
use App\Http\Controllers\AdministratorController;

// Public routes
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route(auth()->user()->role === 'system_admin' ? 'admin.dashboard' : 
                                (auth()->user()->role === 'parking_admin' ? 'parking-admin.dashboard' : 'driver.dashboard'));
    }
    return view('welcome');
});

// Authentication routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// System Admin Routes (All Management)
Route::middleware(['auth', 'role:system_admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    
    // User Management
    Route::resource('users', UserController::class);
    Route::post('users/{user}/suspend', [UserController::class, 'suspend'])->name('users.suspend');
    Route::post('users/{user}/activate', [UserController::class, 'activate'])->name('users.activate');
    
    // Reservation Management
    Route::resource('reservations', ReservationController::class);
    Route::post('reservations/{reservation}/cancel', [ReservationController::class, 'cancel'])->name('reservations.cancel');
    Route::delete('reservations/{reservation}/force-delete', [ReservationController::class, 'forceDelete'])->name('reservations.force-delete');
    
    // Parking Slot Management
    Route::resource('parking_slots', ParkingSlotController::class, [
        'parameters' => ['parking_slot' => 'slot']
    ]);
    
    // System Parameters Management
    Route::resource('system-parameters', SystemParameterController::class);
    
    // Administrator Management
    Route::resource('administrators', AdministratorController::class);
});

// Parking Administrator Routes
Route::middleware(['auth', 'role:parking_admin'])->prefix('parking-admin')->group(function () {
    Route::get('/dashboard', [ParkingAdminDashboardController::class, 'index'])->name('parking-admin.dashboard');
    
    // Manage parking slots
    Route::resource('slots', ParkingSlotController::class, [
        'parameters' => ['slot' => 'slot']
    ]);
    
    // View reservations and history
    Route::get('reservations', [ReservationController::class, 'index'])->name('parking-admin.reservations');
    Route::get('reservations/{reservation}', [ReservationController::class, 'show'])->name('parking-admin.reservations.show');
    
    // Availability checking
    Route::get('check-availability', [ParkingSlotController::class, 'getAvailable'])->name('parking-admin.check-availability');
});

// Driver/User Routes
Route::middleware(['auth', 'role:driver'])->prefix('driver')->group(function () {
    Route::get('/dashboard', [DriverDashboardController::class, 'index'])->name('driver.dashboard');
    
    // Make reservation
    Route::get('make-reservation', [DriverDashboardController::class, 'makeReservation'])->name('driver.make-reservation');
    Route::post('store-reservation', [DriverDashboardController::class, 'storeReservation'])->name('driver.store-reservation');
    
    // View my reservations
    Route::get('my-reservations', [ReservationController::class, 'myReservations'])->name('driver.my-reservations');
    Route::get('reservation/{reservation}', [DriverDashboardController::class, 'viewReservation'])->name('driver.view-reservation');
    Route::post('reservation/{reservation}/cancel', [DriverDashboardController::class, 'cancelReservation'])->name('driver.cancel-reservation');
    
    // Check availability
    Route::get('check-availability', [DriverDashboardController::class, 'checkAvailability'])->name('driver.check-availability');
});

// API Routes for real-time availability check
Route::get('api/check-availability', [ReservationController::class, 'checkAvailability'])->name('api.check-availability');
