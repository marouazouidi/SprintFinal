<?php

use App\Http\Controllers\Api\BlueprintController;
use App\Http\Controllers\Api\ContentController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function (){

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/blueprints',[BlueprintController::class, 'index']);
    Route::post('/blueprints',[BlueprintController::class, 'store']);
    Route::get('/blueprints/{blueprint}',[BlueprintController::class, 'show']);
    Route::put('/blueprints/{blueprint}',[BlueprintController::class, 'update']);
    Route::delete('/blueprints/{blueprint}',[BlueprintController::class, 'destroy']);

    Route::post('/content/repurpose',[ContentController::class, 'repurpose']
);
});
