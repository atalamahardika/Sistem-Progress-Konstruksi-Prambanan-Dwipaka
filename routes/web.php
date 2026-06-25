<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WeeklyReportPdfController;

Route::get('/', function () {
    return view('welcome');
});

// Route untuk mencetak PDF laporan mingguan
Route::get('/weekly-report/{record}/pdf', [WeeklyReportPdfController::class, 'download'])
    ->name('weekly-report.pdf')
    ->middleware('auth'); // Pastikan hanya user login yang bisa akses