<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminAuthController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', [PackageController::class, 'index']);
Route::get('/packages', [PackageController::class, 'allPackages']);
Route::get('/package/{id}', [PackageController::class, 'show']);

/*
|--------------------------------------------------------------------------
| USER AUTH ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // PROFILE
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/update', [ProfileController::class,'updateProfile']);
    Route::post('/profile/password', [ProfileController::class,'updatePassword']);

    // BOOKING
    Route::get('/book/{id}', [BookingController::class, 'create']);
    Route::post('/book', [BookingController::class, 'store']);

    // PAYMENT
    Route::get('/payment/{id}', [BookingController::class, 'payment']);
    Route::post('/payment-success/{id}', [BookingController::class, 'paymentSuccess']);

    // INVOICE
    Route::get('/invoice/{id}', [BookingController::class, 'invoice']);

    // BOOKINGS
    Route::get('/my-bookings', [BookingController::class, 'index']);
    Route::get('/cancel/{id}', [BookingController::class,'cancelBooking']);
});

/*
|--------------------------------------------------------------------------
| ADMIN AUTH
|--------------------------------------------------------------------------
*/

Route::get('/admin-login', [AdminAuthController::class,'login'])->name('admin.login');
Route::post('/admin-login', [AdminAuthController::class,'loginPost']);
Route::get('/admin-logout', [AdminAuthController::class,'logout']);

/*
|--------------------------------------------------------------------------
| ADMIN PANEL
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','admin'])->prefix('admin')->group(function () {

    Route::get('/dashboard', [AdminController::class,'dashboard']);

    // PACKAGES
    Route::get('/packages', [AdminController::class,'packages']);
    Route::get('/add-package', [AdminController::class,'createPackage']);
    Route::post('/add-package', [AdminController::class,'storePackage']);
    Route::get('/edit-package/{id}', [AdminController::class,'editPackage']);
    Route::post('/update-package/{id}', [AdminController::class,'updatePackage']);
    Route::get('/delete-package/{id}', [AdminController::class,'deletePackage']);

    // BOOKINGS
    Route::get('/bookings', [AdminController::class,'bookings']);
    Route::get('/approve-booking/{id}', [AdminController::class,'approveBooking']);
    Route::get('/reject-booking/{id}', [AdminController::class,'rejectBooking']);
    Route::get('/process-refund/{id}', [AdminController::class,'processRefund']);

    // USERS
    Route::get('/users', [AdminController::class,'users']);
    Route::get('/delete-user/{id}', [AdminController::class,'deleteUser']);

});

require __DIR__.'/auth.php';