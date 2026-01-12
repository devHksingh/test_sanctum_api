<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\PostController;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::get('/health', function() {
    return response()->json(['status' => 'OK'], 200);
});
// Auth Routes
// Signup Route
Route::post('signup',[AuthController::class,'signup']);
// Login Route
Route::post('login',[AuthController::class,'login']);
// Route::post('logout',[AuthController::class,'logout'])->middleware('auth:sanctum');
// Protected Route
// Route::group(['middleware' => ['auth:sanctum']], function(){
//     // Logout Route
//     Route::post('logout',[AuthController::class,'logout']);
// });

// Post Routes (Protected Routes) API Resource Controller



Route::middleware('auth:sanctum')->group(function(){
    Route::post('logout',[AuthController::class,'logout']);
    Route::apiResource('posts',PostController::class)->middleware('auth:sanctum');
});