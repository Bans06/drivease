<?php

use App\\Http\\Controllers\\AccountController;
use App\\Http\\Controllers\\AdminController;
use App\\Http\\Controllers\\AuthController;
use App\\Http\\Controllers\\BookingController;
use App\\Http\\Controllers\\DriverController;
use App\\Http\\Controllers\\HomeController;
use App\\Http\\Controllers\\KhaltiPaymentController;
use App\\Http\\Controllers\\VehicleController;
use Illuminate\\Support\\Facades\\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/vehicles', [VehicleController::class, 'index'])->name('vehicles.index');
Route::get('/vehicles/{vehicle:slug}', [VehicleController::class, 'show'])->name('vehicles.show');
Route::view('/how-it-works', 'pages.how-it-works')->name('how-it-works');
Route::view('/about', 'pages.about')->name('about');
Route::view('/contact', 'pages.contact')->name('contact');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1')->name('login.store');
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Khalti redirects the customer back to this URL. The pidx is matched to a
// server-created payment record and verified with Khalti's lookup API.
Route::get('/payments/khalti/callback', [KhaltiPaymentController::class, 'callback'])
    ->middleware('auth')
    ->name('payments.khalti.callback');

Route::middleware('auth')->group(function (): void {
    Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::get('/bookings/{booking}/confirmation', [BookingController::class, 'confirmation'])->name('bookings.confirmation');
    Route::get('/bookings/{booking}/invoice', [BookingController::class, 'invoice'])->name('bookings.invoice');
    Route::middleware('role:customer')->group(function (): void {
        Route::get('/account', [AccountController::class, 'dashboard'])->name('account.dashboard');
        Route::get('/account/profile', [AccountController::class, 'profile'])->name('account.profile');
        Route::put('/account/profile', [AccountController::class, 'updateProfile'])->name('account.profile.update');
        Route::post('/account/notifications/{notification}/read', [AccountController::class, 'markNotificationRead'])->name('account.notifications.read');
        Route::post('/vehicles/{vehicle}/favorite', [AccountController::class, 'favorite'])->name('vehicles.favorite');
        Route::post('/vehicles/{vehicle}/bookings', [BookingController::class, 'store'])->name('bookings.store');
        Route::post('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
        Route::post('/bookings/{booking}/review', [AccountController::class, 'review'])->name('bookings.review');
        Route::post('/bookings/{booking}/payments/khalti', [KhaltiPaymentController::class, 'initiate'])
            ->name('payments.khalti.initiate');
    });
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:administrator,vehicle_manager'])->group(function (): void {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/vehicles', [AdminController::class, 'vehicles'])->name('vehicles.index');
    Route::get('/categories', [AdminController::class, 'categories'])->name('categories');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::put('/categories/{category}', [AdminController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/categories/{category}', [AdminController::class, 'destroyCategory'])->name('categories.destroy');
    Route::get('/vehicles/create', [AdminController::class, 'createVehicle'])->name('vehicles.create');
    Route::post('/vehicles', [AdminController::class, 'storeVehicle'])->name('vehicles.store');
    Route::get('/vehicles/{vehicle}/edit', [AdminController::class, 'editVehicle'])->name('vehicles.edit');
    Route::put('/vehicles/{vehicle}', [AdminController::class, 'updateVehicle'])->name('vehicles.update');
    Route::delete('/vehicles/{vehicle}', [AdminController::class, 'destroyVehicle'])->name('vehicles.destroy');
    Route::get('/bookings', [AdminController::class, 'bookings'])->name('bookings');
    Route::patch('/bookings/{booking}', [AdminController::class, 'updateBooking'])->name('bookings.update');
    Route::middleware('role:administrator')->group(function (): void {
        Route::get('/payments', [AdminController::class, 'payments'])->name('payments');
        Route::post('/bookings/{booking}/payments', [AdminController::class, 'storePayment'])->name('payments.store');
        Route::patch('/payments/{payment}', [AdminController::class, 'updatePayment'])->name('payments.update');
        Route::get('/customers', [AdminController::class, 'customers'])->name('customers');
        Route::get('/drivers', [AdminController::class, 'drivers'])->name('drivers');
        Route::patch('/drivers/{driver}', [AdminController::class, 'updateDriver'])->name('drivers.update');
        Route::get('/reviews', [AdminController::class, 'reviews'])->name('reviews');
        Route::patch('/reviews/{review}', [AdminController::class, 'updateReview'])->name('reviews.update');
        Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
        Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
        Route::put('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
    });
});

Route::get('/driver', [DriverController::class, 'dashboard'])
    ->middleware(['auth', 'role:driver'])
    ->name('driver.dashboard');
