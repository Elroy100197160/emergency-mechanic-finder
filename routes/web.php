
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\MechanicController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\OfflineDirectoryController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

// Homepage
Route::get('/', function () {
    return view('welcome');
});

// Offline Emergency Mechanic Directory
Route::get('/offline-directory', [OfflineDirectoryController::class, 'index'])
    ->name('offline-directory.index');

Route::get('/offline-directory/data', [OfflineDirectoryController::class, 'data'])
    ->name('offline-directory.data');

// Mechanic Search
Route::get('/mechanics', [MechanicController::class, 'index']);

// Mechanic Registration
Route::get('/mechanics/register', [MechanicController::class, 'create']);

Route::post('/mechanics/register', [MechanicController::class, 'store']);

// Customer Reviews
Route::post('/mechanics/{mechanic}/reviews', [ReviewController::class, 'store'])
    ->middleware('auth')
    ->name('mechanics.reviews.store');

// Individual Mechanic Profile
Route::get('/mechanics/{mechanic}', [MechanicController::class, 'show'])
    ->name('mechanics.show');

// Customer Registration
Route::get('/register', [RegisteredUserController::class, 'create'])
    ->name('register');

Route::post('/register', [RegisteredUserController::class, 'store']);

// Customer Login
Route::get('/login', [AuthenticatedSessionController::class, 'create'])
    ->name('login');

Route::post('/login', [AuthenticatedSessionController::class, 'store'])
    ->middleware('throttle:6,1');

// Customer Logout
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');
