<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;




Route::middleware('auth.token')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);


});
