<?php

use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\CmsController;
use App\Http\Controllers\Api\PackageController;
use Illuminate\Support\Facades\Route;

Route::get('cms', [CmsController::class, 'index']);

Route::get('packages', [PackageController::class, 'index']);
Route::get('packages/{id}', [PackageController::class, 'show']);

Route::post('bookings', [BookingController::class, 'store'])
    ->middleware('throttle:bookings');
