<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\ContainerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ContainerDetailController;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Generator;

Route::get('/test-qr-gd', function () {
    return QrCode::format('png')
        ->size(200)
        ->errorCorrection('H')
        ->generate('HELLO');
});

Route::get('/test-qrcode2', function () {
    return QrCode::size(200)->generate('Hello from Facade');
});

Route::get('/test-qrcode', function () {
    $qrcode = new Generator;
    return $qrcode->size(200)->generate('Hello from direct Generator');
});


Route::get('/test-pdf', function () {
    $pdf = Pdf::loadHTML('<h1>Hello World</h1>');
    return $pdf->download('test.pdf');
});

Route::get('/test-qr', function () {
    return QrCode::format('png')->size(200)->generate('HELLO', driver: 'gd');
});


Route::post('/containers/print', [ContainerController::class, 'print'])->name('containers.print');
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
