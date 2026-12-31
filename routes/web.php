<?php

use App\Http\Controllers\CalibrationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\MasterController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('equipments', EquipmentController::class);

Route::get('maintenances', [MaintenanceController::class, 'index'])->name('maintenances.index');
Route::post('maintenances', [MaintenanceController::class, 'store'])->name('maintenances.store');
Route::delete('maintenances/{maintenance}', [MaintenanceController::class, 'destroy'])->name('maintenances.destroy');

Route::get('calibrations', [CalibrationController::class, 'index'])->name('calibrations.index');
Route::post('calibrations', [CalibrationController::class, 'store'])->name('calibrations.store');
Route::delete('calibrations/{calibration}', [CalibrationController::class, 'destroy'])->name('calibrations.destroy');

Route::get('master', [MasterController::class, 'index'])->name('master.index');
Route::post('master/categories', [MasterController::class, 'storeCategory'])->name('master.categories.store');
Route::delete('master/categories/{category}', [MasterController::class, 'destroyCategory'])->name('master.categories.destroy');
Route::post('master/locations', [MasterController::class, 'storeLocation'])->name('master.locations.store');
Route::delete('master/locations/{location}', [MasterController::class, 'destroyLocation'])->name('master.locations.destroy');
