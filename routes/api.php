<?php

use App\Http\Controllers\ApiController;
use App\Http\Controllers\Api\ApiMasterController;
use App\Http\Controllers\Api\ApiTransactionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public Authentication Endpoint
Route::post('/login', [ApiController::class, 'login']);

// Sanctum Protected API Endpoints
Route::middleware('auth:sanctum')->group(function () {
    
    // Auth & Profile
    Route::post('/logout', [ApiController::class, 'logout']);
    Route::get('/user', [ApiController::class, 'userProfile']);

    // Customer Status Laundry Tracking
    Route::get('/status-laundry', [ApiController::class, 'statusLaundry']);

    // Master Services CRUD API
    Route::get('/services', [ApiMasterController::class, 'listServices']);
    Route::post('/services', [ApiMasterController::class, 'storeService']);
    Route::get('/services/{id}', [ApiMasterController::class, 'showService']);
    Route::put('/services/{id}', [ApiMasterController::class, 'updateService']);
    Route::delete('/services/{id}', [ApiMasterController::class, 'destroyService']);

    // Master Customers CRUD API
    Route::get('/customers', [ApiMasterController::class, 'listCustomers']);
    Route::post('/customers', [ApiMasterController::class, 'storeCustomer']);
    Route::get('/customers/{id}', [ApiMasterController::class, 'showCustomer']);
    Route::put('/customers/{id}', [ApiMasterController::class, 'updateCustomer']);
    Route::delete('/customers/{id}', [ApiMasterController::class, 'destroyCustomer']);

    // Transactions API Management
    Route::post('/transactions', [ApiTransactionController::class, 'storeTransaction']);
    Route::patch('/transactions/{id}/status', [ApiTransactionController::class, 'updateStatus']);
    Route::patch('/transactions/{id}/pay', [ApiTransactionController::class, 'markAsPaid']);

    // Reporting & Statistics Dashboard API
    Route::get('/stats', [ApiTransactionController::class, 'getDashboardStats']);

    // Upload API Endpoints
    Route::post('/upload/profile', [\App\Http\Controllers\Api\ApiUploadController::class, 'uploadProfile']);
    Route::post('/upload/transaction/{id}/condition', [\App\Http\Controllers\Api\ApiUploadController::class, 'uploadCondition']);
    Route::post('/upload/transaction/{id}/payment-proof', [\App\Http\Controllers\Api\ApiUploadController::class, 'uploadPaymentProof']);

    // Receipt API
    Route::get('/transactions/{id}/receipt', [ApiTransactionController::class, 'getReceipt']);
});
