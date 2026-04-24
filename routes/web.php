<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PhoneNumberController;

// Main phone numbers listing page
Route::get('/', [PhoneNumberController::class, 'index'])->name('phone-numbers.index');

// API routes for AJAX requests
Route::prefix('api')->group(function () {
    Route::get('/phone-numbers', [PhoneNumberController::class, 'getData'])->name('api.phone-numbers.data');
    Route::get('/phone-numbers/statistics', [PhoneNumberController::class, 'getStatistics'])->name('api.phone-numbers.statistics');
    Route::get('/phone-numbers/filters', [PhoneNumberController::class, 'getFilterOptions'])->name('api.phone-numbers.filters');
    Route::post('/phone-numbers/validate', [PhoneNumberController::class, 'bulkValidate'])->name('api.phone-numbers.validate');
    Route::post('/phone-numbers/validate-single', [PhoneNumberController::class, 'validateSingle'])->name('api.phone-numbers.validate-single');
    Route::post('/phone-numbers/import', [PhoneNumberController::class, 'import'])->name('api.phone-numbers.import');
});
