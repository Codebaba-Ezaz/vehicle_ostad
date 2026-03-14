<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\VehicleController;
use Illuminate\Support\Facades\Route;

// public routes
Route::get('/', [VehicleController::class, 'index'])->name('vehicles.index');
Route::get('/vehicles/{id}', [VehicleController::class, 'show'])->name('vehicles.show');

// auth routes
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// protected routes (must be logged in)
Route::middleware('auth')->group(function () {

    // vehicle management
    Route::get('/my-vehicles', [VehicleController::class, 'myVehicles'])->name('my.vehicles');
    Route::get('/vehicles/create', [VehicleController::class, 'create'])->name('vehicles.create');
    Route::post('/vehicles', [VehicleController::class, 'store'])->name('vehicles.store');
    Route::get('/vehicles/{id}/edit', [VehicleController::class, 'edit'])->name('vehicles.edit');
    Route::put('/vehicles/{id}', [VehicleController::class, 'update'])->name('vehicles.update');
    Route::delete('/vehicles/{id}', [VehicleController::class, 'destroy'])->name('vehicles.destroy');
    Route::post('/vehicles/{id}/toggle', [VehicleController::class, 'toggleActive'])->name('vehicles.toggle');
    Route::delete('/vehicle-images/{imageId}', [VehicleController::class, 'deleteImage'])->name('vehicle.image.delete');

    // favorites
    Route::post('/favorites/{vehicleId}', [FavoriteController::class, 'toggle'])->name('favorites.toggle');
    Route::get('/my-favorites', [FavoriteController::class, 'myFavorites'])->name('my.favorites');

    // messages
    Route::post('/messages/{vehicleId}', [MessageController::class, 'send'])->name('messages.send');
    Route::get('/inbox', [MessageController::class, 'inbox'])->name('messages.inbox');
    Route::get('/sent-messages', [MessageController::class, 'sent'])->name('messages.sent');
    Route::post('/messages/{id}/read', [MessageController::class, 'markRead'])->name('messages.read');
});
