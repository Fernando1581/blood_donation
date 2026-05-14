<?php

use App\Http\Controllers\BloodDonationController;
use App\Http\Controllers\BloodReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    Route::resource('blood-donations', BloodDonationController::class);
    Route::get('/blood-reports', [BloodReportController::class, 'index'])
        ->name('blood.reports');
    Route::get('/blood-reports/pdf', [BloodReportController::class, 'exportPdf'])
        ->name('blood.reports.pdf');
});

Route::resource('blood-donations', BloodDonationController::class)
    ->names([
        'index'   => 'blood.index',
        'create'  => 'blood.create',
        'store'   => 'blood.store',
        'show'    => 'blood.show',
        'edit'    => 'blood.edit',
        'update'  => 'blood.update',
        'destroy' => 'blood.destroy',
    ]);

require __DIR__.'/auth.php';
