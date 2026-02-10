<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChannelController;
      #channel  route

Route::prefix('channels')->group(function () {
    Route::get('/', [ChannelController::class, 'index']);
    Route::post('/',[ChannelController::class, 'store']);
    Route::get('/{id}',[ChannelController::class,'show']);
    Route::put('/{id}', [ChannelController::class, 'update']);
    Route::delete('/{id}',[ChannelController::class,'destroy']);
});
