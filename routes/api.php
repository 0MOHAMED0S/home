<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FreelancerController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::post('/freelancer/register', [FreelancerController::class, 'register']);

Route::post('/admin/login', [AdminController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::middleware('admin')->prefix('admin')->group(function () {
        Route::get('/freelancers/pending', [AdminController::class, 'pending']);
        Route::post('/freelancer/{id}/approve', [AdminController::class, 'approve']);
        Route::post('/freelancer/{id}/reject', [AdminController::class, 'reject']);
    });

    Route::middleware('freelancer.approved')->prefix('freelancer')->group(function () {
        Route::get('/me', function(Request $request){
            return $request->user()->load('freelancer');
        });
    });
});

// Admin Category Routes
Route::middleware(['auth:sanctum', 'admin'])->group(function () {
    Route::post('/admin/category', [AdminController::class, 'store_category']);
    Route::post('/admin/category/{id}', [AdminController::class, 'update_category']);
    Route::delete('/admin/category/{id}', [AdminController::class, 'destroy_category']);
    Route::get('/admin/categories', [AdminController::class, 'index_category']);
});
Route::get('/categories', function () {
    return \App\Models\Category::all();
});
