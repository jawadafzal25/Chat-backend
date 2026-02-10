<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WorkspaceController;
use App\Http\Controllers\ChannelController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\AuthController;

Route::get('/ping', function() {
    return response()->json(['message' => 'API is working']);
});
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth.token')->group(function () {
      #protecting Routes
    Route::get('/users', [UserController::class, 'index']);
     Route::post('/users', [UserController::class, 'store']);
      Route::post('/files/upload', [FileController::class, 'upload']);

     Route::get('/messages', [MessageController::class, 'index']);
    Route::post('/messages', [MessageController::class, 'store']);

     Route::get('/channels', [ChannelController::class, 'index']);
    Route::post('/channels', [ChannelController::class, 'store']);

    Route::get('/workspaces', [WorkspaceController::class, 'index']);
    Route::post('/workspaces', [WorkspaceController::class, 'store']);


    // Include separate route files
    require __DIR__.'/auth.php';
    require __DIR__.'/users.php';
    require __DIR__.'/messages.php';
    require __DIR__.'/files.php';
    require __DIR__.'/channels.php';
    require __DIR__.'/teams.php';
    require __DIR__.'/workspaces.php';
});
