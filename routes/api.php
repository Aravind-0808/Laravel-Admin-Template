<?php

use App\Http\Controllers\Api\UserApiController;
use App\Http\Controllers\Api\RoleApiController;
use App\Http\Controllers\Api\DashboardApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// API v1 Routes
Route::prefix('v1')->group(function () {
    
    // Dashboard API Routes
    Route::prefix('dashboard')->group(function () {
        Route::get('/stats', [DashboardApiController::class, 'stats']);
        Route::get('/users-by-role', [DashboardApiController::class, 'usersByRole']);
        Route::get('/monthly-registrations', [DashboardApiController::class, 'monthlyRegistrations']);
        Route::post('/clear-cache', [DashboardApiController::class, 'clearCache']);
    });

    // User API Routes
    Route::prefix('users')->group(function () {
        Route::get('/', [UserApiController::class, 'index']);
        Route::post('/', [UserApiController::class, 'store']);
        Route::get('/search', [UserApiController::class, 'search']);
        Route::get('/active', [UserApiController::class, 'activeUsers']);
        Route::get('/{id}', [UserApiController::class, 'show']);
        Route::put('/{id}', [UserApiController::class, 'update']);
        Route::patch('/{id}', [UserApiController::class, 'update']);
        Route::delete('/{id}', [UserApiController::class, 'destroy']);
        Route::patch('/{id}/toggle-status', [UserApiController::class, 'toggleStatus']);
    });

    // Role API Routes
    Route::prefix('roles')->group(function () {
        Route::get('/', [RoleApiController::class, 'index']);
        Route::post('/', [RoleApiController::class, 'store']);
        Route::get('/{id}', [RoleApiController::class, 'show']);
        Route::put('/{id}', [RoleApiController::class, 'update']);
        Route::patch('/{id}', [RoleApiController::class, 'update']);
        Route::delete('/{id}', [RoleApiController::class, 'destroy']);
        Route::get('/{id}/users', [RoleApiController::class, 'getRoleWithUsers']);
    });
});

// Health check endpoint
Route::get('/health', function () {
    return response()->json([
        'status' => 'healthy',
        'timestamp' => now()->toDateTimeString(),
        'app' => config('app.name'),
        'version' => 'v1.0.0'
    ]);
});
