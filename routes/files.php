<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FileController;
      #file route
Route::prefix('files')->group(function () {
    Route::post('/upload', [FileController::class, 'upload']);
});
