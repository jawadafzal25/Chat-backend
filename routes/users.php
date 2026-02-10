<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
# Users Routes
Route::prefix('users')->group(function () {
    Route::get('/', [UserController::class, 'index']);
    // Route::post('/', [UserController::class, 'store']);
    Route::get('/{id}', [UserController::class, 'show']);
    Route::put('/{id}', [UserController::class, 'update']);
    Route::put('/{id}/change-password', [UserController::class, 'changePassword']);
    Route::delete('/{id}', [UserController::class, 'destroy']);
});
