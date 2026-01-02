<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\ServiceAssignmentController;
use App\Http\Controllers\Admin\ServiceTrackingController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;



Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');



Route::middleware(['auth'])->group(function () {

 

    Route::middleware(['auth'])->group(function () {
        Route::get('/dashboard', [DashboardController::class,'index'])->name('dashboard');


    });

    
    Route::resource('clients', ClientController::class);

    
    Route::resource('services', ServiceController::class);

    
    Route::get('assignments', [ServiceAssignmentController::class,'index'])
        ->name('assignments.index');
    Route::post('assignments/{client}/assign', [ServiceAssignmentController::class,'assign'])
        ->name('assignments.assign');
    Route::delete(
        'assignments/{client}/{service}',
        [ServiceAssignmentController::class, 'remove']
    )->name('assignments.remove');

    
    Route::prefix('tracking')->group(function () {
        Route::get('/', [ServiceTrackingController::class,'index'])->name('tracking.index');
        Route::post('/create', [ServiceTrackingController::class,'createEntry'])->name('tracking.create');
        Route::put('/{tracking}', [ServiceTrackingController::class,'updateStatus'])->name('tracking.update');
        Route::delete('/{tracking}', [ServiceTrackingController::class,'destroy'])->name('tracking.destroy');
    });

    
    Route::prefix('reports')->group(function () {
        Route::get('/', [ReportController::class,'index'])->name('reports.index');
        Route::get('/summary', [ReportController::class,'summary'])->name('reports.summary');
        Route::get('/export', [ReportController::class,'export'])->name('reports.export');
    });
});
