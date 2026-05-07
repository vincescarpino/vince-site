<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Tools\ConverterController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::prefix('tools')->name('tools.')->group(function () {
    Route::get('/converter', [ConverterController::class, 'index'])->name('converter');
    Route::post('/converter', [ConverterController::class, 'store'])->name('converter.store');
    Route::get('/converter/{conversion}/status', [ConverterController::class, 'status'])->name('converter.status');
    Route::get('/converter/{conversion}/download', [ConverterController::class, 'download'])->name('converter.download');
});

require __DIR__.'/settings.php';
