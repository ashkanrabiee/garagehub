<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CustomerController;
use App\Http\Controllers\Api\V1\VehicleController;
use App\Http\Controllers\Api\V1\AppointmentController;
use App\Http\Controllers\Api\V1\RepairController;
use App\Http\Controllers\Api\V1\InvoiceController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Public routes
    Route::post('login', [AuthController::class, 'login']);
    Route::post('register', [AuthController::class, 'register']);

    // Protected routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('user', [AuthController::class, 'user']);

        // Customer routes
        Route::get('my-vehicles', [VehicleController::class, 'myVehicles']);
        Route::apiResource('vehicles', VehicleController::class)->only(['index', 'show']);
        Route::apiResource('appointments', AppointmentController::class)->only(['index', 'store']);
        Route::patch('appointments/{appointment}/cancel', [AppointmentController::class, 'cancel']);
        Route::get('my-repairs', [RepairController::class, 'myRepairs']);
        Route::apiResource('repairs', RepairController::class)->only(['index', 'show']);
        Route::get('my-invoices', [InvoiceController::class, 'myInvoices']);
        Route::apiResource('invoices', InvoiceController::class)->only(['index', 'show']);
    });
});
