<?php

use App\Http\Controllers\Api\OrderController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


// Orders API
Route::prefix('orders')->group(function () {

    // ১ অর্ডার তৈরি (POST /api/orders)
    Route::post('/', [OrderController::class, 'store']);

    // ২️ অর্ডার দেখার জন্য (GET /api/orders/{order})
    Route::get('{order}', [OrderController::class, 'show']);

    // ৩ অর্ডার পেইড হিসেবে মার্ক করা (POST /api/orders/{order}/pay)
    Route::post('{order}/pay', [OrderController::class, 'pay']);
});
