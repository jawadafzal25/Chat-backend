<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MessageController;

          # messages route
Route::prefix('messages')->group(function () {
    Route::get('/', [MessageController::class, 'index']);
    Route::post('/', [MessageController::class, 'store']);
    Route::get('/{id}', [MessageController::class, 'show']); //
    Route::get('/channel/{channelId}', [MessageController::class, 'channelMessages']);
    Route::get('/private/{userId}', [MessageController::class, 'privateMessages']);
    Route::delete('/{id}', [MessageController::class, 'destroy']);
});

