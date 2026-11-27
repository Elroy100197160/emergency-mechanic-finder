
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MechanicController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/mechanics', [MechanicController::class, 'index']);

Route::get('/mechanics/register', [MechanicController::class, 'create']);
Route::post('/mechanics/register', [MechanicController::class, 'store']);

Route::post('/mechanics/{mechanic}/reviews', [ReviewController::class, 'store'])
    ->middleware('auth')
    ->name('mechanics.reviews.store');

Route::get('/mechanics/{mechanic}', [MechanicController::class, 'show'])
    ->name('mechanics.show');

Route::get('/register', [RegisteredUserController::class, 'create'])
    ->name('register');

Route::post('/register', [RegisteredUserController::class, 'store']);

Route::get('/login', [AuthenticatedSessionController::class, 'create'])
    ->name('login');

Route::post('/login', [AuthenticatedSessionController::class, 'store'])
    ->middleware('throttle:6,1');

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');
