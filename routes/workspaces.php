<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WorkspaceController;
          // Workspace Routes
    Route::prefix('workspaces')->group(function () {
    Route::get('/',  [WorkspaceController::class, 'index']);
    Route::post('/', [WorkspaceController::class, 'store']);
    Route::get('/{id}', [WorkspaceController::class,'show']);
    Route::put('/{id}', [WorkspaceController::class,'update']);
    Route::delete('/{id}', [WorkspaceController::class, 'destroy']);

});
