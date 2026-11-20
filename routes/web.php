
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MechanicController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/mechanics', [MechanicController::class, 'index']);

Route::get('/mechanics/register', [MechanicController::class, 'create']);

Route::post('/mechanics/register', [MechanicController::class, 'store']);
