<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\ContainerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ContainerDetailController;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

Route::resource('containers', ContainerController::class);

Route::resource('materials', MaterialController::class);
Route::post('/materials/import', [MaterialController::class, 'importCsv'])->name('materials.import');

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('containers/{container}')->group(function () {
    Route::get('details', [ContainerDetailController::class, 'index'])->name('containers.details.index');
    Route::post('details', [ContainerDetailController::class, 'store'])->name('containers.details.store');
    Route::delete('details/{id}', [ContainerDetailController::class, 'destroy'])->name('containers.details.destroy');
});

