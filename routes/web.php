<?php

use App\Http\Controllers\DiagnosaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DiagnosaController::class, 'index']);
Route::get('/diagnosa', [DiagnosaController::class, 'wizard']);
Route::post('/diagnosa/proses', [DiagnosaController::class, 'proses']);
