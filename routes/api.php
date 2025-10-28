<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\GroupMasterController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('groupmaster')->group(function(){
    Route::get('/', [GroupMasterController::class,'index']);
    Route::get('/{id}', [GroupMasterController::class,'show']);
    Route::post('/', [GroupMasterController::class,'store']);
    Route::put('/{id}', [GroupMasterController::class,'update']);
    Route::delete('/{id}', [GroupMasterController::class,'destroy']);


});

