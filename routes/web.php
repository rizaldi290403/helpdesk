<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AgentController;
use App\Http\Controllers\DailyCheckController;
use App\Http\Controllers\Admin\AssetController;
use App\Http\Controllers\Admin\AssetMaintenanceController;
use App\Http\Controllers\Admin\PreventiveMaintenanceController;

Route::get('/', function () {
    return redirect()->route('tickets.public.create');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// LAPOR IT - AKSES PUBLIK TANPA LOGIN
Route::get('/lapor-it', [TicketController::class, 'publicCreate'])
    ->name('tickets.public.create');

Route::post('/lapor-it', [TicketController::class, 'publicStore'])
    ->middleware('throttle:10,1')
    ->name('tickets.public.store');

Route::middleware('auth')->group(function () {

    // rute profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // rute kehalaman tiket
    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');

    // rute it support
    Route::middleware('can:it')->group(function () {
        Route::post('/tickets/{ticket}/take', [TicketController::class, 'take'])->name('tickets.take');
        Route::post('/tickets/{ticket}/resolve', [TicketController::class, 'resolve'])->name('tickets.resolve');
    });

    // rute admin
    Route::middleware('can:admin')->group(function () {
        Route::get('/tickets/export', [TicketController::class, 'export'])->name('tickets.export');
    });

    // rute kelola user sama master agent
    Route::middleware('can:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
        Route::resource('agents', AgentController::class)->except(['show']);
        Route::resource('assets', AssetController::class)->except(['show']);
        Route::resource(
            'assets.maintenances',
            AssetMaintenanceController::class
        )->except(['show'])->parameters([
            'assets' => 'asset',
            'maintenances' => 'maintenance',
        ]);
        Route::resource('preventive-maintenances', PreventiveMaintenanceController::class)
        ->except(['show']);
    });

    // rute cek harian
    Route::middleware('can:daily-check-view')->group(function () {
        Route::get('/daily-checks', [DailyCheckController::class, 'index'])
            ->name('daily-checks.index');
    });

    Route::middleware('can:daily-check-manage')->group(function () {
        Route::get('/daily-checks/create', [DailyCheckController::class, 'create'])
            ->name('daily-checks.create');

        Route::post('/daily-checks', [DailyCheckController::class, 'store'])
            ->name('daily-checks.store');
    });
});

require __DIR__.'/auth.php';
