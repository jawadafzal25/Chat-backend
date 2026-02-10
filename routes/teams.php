<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TeamController;
             #teams routes
Route::prefix('teams')->group(function () {
    Route::get('/', [TeamController::class,'index']);
    Route::post('/',[TeamController::class,'store']);
    Route::get('/{id}',[TeamController::class,'show']);
    Route::put('/{id}',[TeamController::class, 'update']);
    Route::delete('/{id}', [TeamController::class, 'destroy']);

});
