<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\ContainerController;

Route::resource('containers', ContainerController::class);

Route::resource('materials', MaterialController::class);
Route::post('/materials/import', [MaterialController::class, 'importCsv'])->name('materials.import');

Route::get('/', function () {
    return view('welcome');
});
