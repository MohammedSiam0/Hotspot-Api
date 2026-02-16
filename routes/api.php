<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CardVerificationController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {
    
    // Card Verification Endpoints
    Route::post('/verify', [CardVerificationController::class, 'verify']);
    Route::post('/quick-verify', [CardVerificationController::class, 'quickVerify']);
    Route::post('/check-status', [CardVerificationController::class, 'checkStatus']);
    
});

/*
|--------------------------------------------------------------------------
| API Usage Examples
|--------------------------------------------------------------------------
|
| 1. Full Verification:
| ----------------------
| POST /api/v1/verify
| Headers:
|   Authorization: Bearer YOUR_API_KEY
|   Content-Type: application/json
| Body:
|   {
|     "random_username": "12345",
|     "random_password": "67890"
|   }
|
| Response:
|   {
|     "success": true,
|     "message": "تم التحقق بنجاح",
|     "data": {
|       "original_username": "553287168863",
|       "original_password": "144824",
|       "random_username": "12345",
|       "random_password": "67890",
|       "status": "used",
|       "was_used": true,
|       "used_at": "2024-01-15 10:30:00"
|     }
|   }
|
|
| 2. Quick Verification:
| -----------------------
| POST /api/v1/quick-verify
| Headers:
|   Authorization: Bearer YOUR_API_KEY
|   Content-Type: application/json
| Body:
|   {
|     "random_username": "12345",
|     "random_password": "67890"
|   }
|
| Response:
|   {
|     "success": true,
|     "username": "553287168863",
|     "password": "144824"
|   }
|
|
| 3. Check Status:
| -----------------
| POST /api/v1/check-status
| Headers:
|   Authorization: Bearer YOUR_API_KEY
|   Content-Type: application/json
| Body:
|   {
|     "random_username": "12345"
|   }
|
| Response:
|   {
|     "success": true,
|     "status": "unused",
|     "is_used": false,
|     "used_at": null
|   }
|
*/