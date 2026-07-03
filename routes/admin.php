<?php

use App\Http\Controllers\Admin\RestaurantController;
use Illuminate\Support\Facades\Route;


Route::prefix('restaurants')->name('restaurants.')->group(function () {
    Route::get('/', [RestaurantController::class, 'index'])->name('index');
    Route::get('/table', [RestaurantController::class, 'table'])->name('table');
    Route::get('/{restaurant}/edit-modal', [RestaurantController::class, 'editModal'])->name('edit-modal');
    Route::post('/', [RestaurantController::class, 'store'])->name('store');
    Route::put('/{restaurant}', [RestaurantController::class, 'update'])->name('update');
    Route::delete('/{restaurant}', [RestaurantController::class, 'destroy'])->name('destroy');
    Route::patch('/{restaurant}/status', [RestaurantController::class, 'updateStatus'])->name('update-status');
});

