<?php

use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;



Route::get('/admin/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');
