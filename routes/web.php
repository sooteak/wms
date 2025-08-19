<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MaterialDetailController;
use App\Http\Controllers\MaterialListController;

Route::resource('material-details', MaterialDetailController::class)->only(['index']);
Route::resource('material-lists', MaterialListController::class);
Route::get('material-details', [MaterialDetailController::class, 'index'])->name('material-details.index');
Route::post('material-details/import-csv', [MaterialDetailController::class, 'importCsv'])->name('material-details.import');


Route::get('/', function () {
    return view('welcome');
});
