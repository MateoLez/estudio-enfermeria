<?php
use App\Http\Controllers\SystemController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('layouts.app');
})->name('home');

Route::controller(SystemController::class)->group(function () {
    Route::prefix('/system')->group(function () {
        Route::post('/generatePDF', 'generatePDF');
    });
});
