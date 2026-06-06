<?php



use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DispatchOTPController;
use App\Http\Controllers\Api\RestockRequestResponseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
/* 
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
 */
/* Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/mfa/verify', [AuthController::class, 'verifyMfa']);
 */
/* Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);
}); */

// Dispatch OTP endpoints
Route::prefix('dispatch')->group(function () {
    Route::post('/generate-otp', [DispatchOTPController::class, 'generateOTP']);
    Route::post('/verify-otp', [DispatchOTPController::class, 'verifyOTP']);
});

// Restock request response endpoints (for patients)
Route::middleware('auth:sanctum')->prefix('restock-requests')->group(function () {
    Route::get('/', [RestockRequestResponseController::class, 'index']);
    Route::get('/{id}', [RestockRequestResponseController::class, 'show']);
    Route::post('/{id}/approve', [RestockRequestResponseController::class, 'approve']);
    Route::post('/{id}/reject', [RestockRequestResponseController::class, 'reject']);
});
