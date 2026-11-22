
<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Farmer\DashboardController as FarmerDashboardController;
use App\Http\Controllers\AlertController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PondController;
use App\Http\Controllers\SensorController;
use App\Http\Controllers\PondThresholdController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', function () {
        return auth()->user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('farmer.dashboard');
    })->name('dashboard');

    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
            ->name('admin.dashboard');
    });

    Route::middleware('role:farmer')->group(function () {
        Route::get('/farmer/dashboard', [FarmerDashboardController::class, 'index'])
            ->name('farmer.dashboard');
    });

});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/ponds', [PondController::class, 'index'])
        ->name('ponds.index');

    Route::get('/ponds/create', [PondController::class, 'create'])
        ->name('ponds.create');

    Route::post('/ponds', [PondController::class, 'store'])
        ->name('ponds.store');

    Route::get('/ponds/{pond}', [PondController::class, 'show'])
        ->name('ponds.show');

    Route::get('/ponds/{pond}/edit', [PondController::class, 'edit'])
        ->name('ponds.edit');

    Route::put('/ponds/{pond}', [PondController::class, 'update'])
        ->name('ponds.update');

    Route::patch('/ponds/{pond}/deactivate', [PondController::class, 'deactivate'])
        ->name('ponds.deactivate');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/sensors', [SensorController::class, 'index'])
        ->name('sensors.index');

    Route::get('/sensors/live-data', [SensorController::class, 'liveData'])
        ->name('sensors.live-data');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/thresholds', [PondThresholdController::class, 'index'])
        ->name('thresholds.index');

    Route::get('/ponds/{pond}/thresholds/{sensorType}', [PondThresholdController::class, 'edit'])
        ->name('thresholds.edit');

    Route::put('/ponds/{pond}/thresholds', [PondThresholdController::class, 'update'])
        ->name('thresholds.update');
});

// Alert management routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/alerts', [AlertController::class, 'index'])
        ->name('alerts.index');

    Route::get('/alerts/{alert}', [AlertController::class, 'show'])
        ->name('alerts.show');

    Route::post('/alerts/{alert}/acknowledge', [AlertController::class, 'acknowledge'])
        ->name('alerts.acknowledge');

    Route::post('/alerts/{alert}/resolve', [AlertController::class, 'resolve'])
        ->name('alerts.resolve');
        
});

require __DIR__.'/auth.php';
