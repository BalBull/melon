<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ParkingController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\ParkingRecordController;
use App\Http\Controllers\AuthController;

// Login Routes (tanpa middleware)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Default route redirect to login
Route::get('/', function () {
    // Always reset and check properly - don't trust session directly
    if (session('authenticated') === true && session('user_role')) {
        // Verify session data is valid
        $validRoles = ['admin', 'petugas', 'owner'];
        if (in_array(session('user_role'), $validRoles)) {
            return redirect()->route('dashboard.' . session('user_role'));
        }
    }
    // Force redirect to login if session is invalid or empty
    session()->forget(['authenticated', 'user_phone', 'user_name', 'user_role']);
    return redirect()->route('login');
})->name('welcome');

// Dashboard Routes with middleware
Route::middleware(['check.authenticated'])->group(function () {
    // Admin Dashboard
    Route::get('/dashboard/admin', function () {
        if (session('user_role') !== 'admin') {
            return redirect()->route('login')->with('error', 'Akses ditolak - Hanya admin yang dapat mengakses');
        }
        $vehicleTypes = \App\Models\VehicleType::all();
        $availableParkingSpaces = \App\Models\ParkingSpace::where('is_occupied', false)->get();
        $allParkingSpaces = \App\Models\ParkingSpace::all();
        return view('dashboard.admin', compact('vehicleTypes', 'availableParkingSpaces', 'allParkingSpaces'));
    })->name('dashboard.admin');

    // Petugas Dashboard
    Route::get('/dashboard/petugas', function () {
        if (session('user_role') !== 'petugas') {
            return redirect()->route('login')->with('error', 'Akses ditolak - Hanya petugas yang dapat mengakses');
        }
        $vehicleTypes = \App\Models\VehicleType::all();
        $availableParkingSpaces = \App\Models\ParkingSpace::where('is_occupied', false)->get();
        return view('dashboard.petugas', compact('vehicleTypes', 'availableParkingSpaces'));
    })->name('dashboard.petugas');

    // Owner Dashboard
    Route::get('/dashboard/owner', function () {
        if (session('user_role') !== 'owner') {
            return redirect()->route('login')->with('error', 'Akses ditolak - Hanya pemilik area yang dapat mengakses');
        }
        return view('dashboard.owner');
    })->name('dashboard.owner');
});

// Protected Routes (dengan middleware check.authenticated)
Route::middleware('check.authenticated')->group(function () {
    // Parking Management Routes
    Route::prefix('parking')->name('parking.')->group(function () {
        Route::get('/dashboard', [ParkingController::class, 'dashboard'])->name('dashboard');
        Route::get('/exit-parking', [ParkingRecordController::class, 'exitParking'])->name('exit-parking');
        Route::post('/add-space', [ParkingController::class, 'addSpace'])->name('add-space');
        Route::post('/update-price', [ParkingController::class, 'updatePrice'])->name('update-price');
        Route::delete('/delete-space/{id}', [ParkingController::class, 'deleteSpace'])->name('delete-space');
        Route::post('/reset-activity', [ParkingController::class, 'resetAllActivity'])->name('reset-activity');
        Route::get('/park-now', [ParkingRecordController::class, 'parkNow'])->name('park-now');
        Route::post('/park-now', [ParkingRecordController::class, 'storeParkNow'])->name('store-park-now');
        Route::get('/receipt/{id}', [ParkingRecordController::class, 'showReceipt'])->name('receipt');
        Route::post('/search', [ParkingController::class, 'searchByLicensePlate'])->name('search');
        Route::get('/check-in', [ParkingRecordController::class, 'checkIn'])->name('check-in');
        Route::post('/check-in', [ParkingRecordController::class, 'storeCheckIn'])->name('store-check-in');
        Route::post('/check-out/{record}', [ParkingRecordController::class, 'checkOut'])->name('check-out');
        Route::get('/history', [ParkingRecordController::class, 'history'])->name('history');
    });

    // Vehicle Management Routes
    Route::resource('vehicles', VehicleController::class);
});


