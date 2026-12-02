<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PosController;

Route::get('/', function () {
    return view('pos');
});

Route::get('/kasir', [PosController::class, 'index']);
Route::post('/kasir/checkout', [PosController::class, 'checkout']);
