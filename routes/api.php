<?php

use App\Http\Controllers\ScanController;
use Illuminate\Support\Facades\Route;


Route::middleware(['web', 'auth'])->post('/scan', [ScanController::class, 'scan'])->name('api.scan');
