<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ResumeController;
use App\Http\Controllers\CoverLetterController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\ShareController;
use App\Http\Controllers\UserController;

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

// Health check endpoint for deployment monitoring
Route::get('/health', function () {
    return response()->json([
        'status' => 'healthy',
        'timestamp' => now(),
        'version' => '1.0.0'
    ]);
});

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [UserController::class, 'show']);
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // Resume and Cover Letter generation
    Route::post('/generate-resume', [ResumeController::class, 'generate']);
    Route::post('/generate-cover-letter', [CoverLetterController::class, 'generate']);
    
    // Export and sharing (Pro features)
    Route::post('/export-pdf', [ExportController::class, 'exportPdf']);
    Route::post('/share', [ShareController::class, 'share']);
    
    // User management
    Route::put('/user/profile', [UserController::class, 'updateProfile']);
    Route::post('/user/subscription', [UserController::class, 'updateSubscription']);
}); 