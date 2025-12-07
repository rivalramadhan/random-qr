<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QrController;

Route::get('/', [QrController::class, 'index'])->name('home');
Route::post('/generate', [QrController::class, 'generate'])->name('qr.generate');

// Route API untuk validasi hasil scan dari Javascript
Route::post('/api/validate-qr', [QrController::class, 'validateScannedQr'])->name('api.validate');
