<?php

use App\Http\Controllers\AppController;
use App\Http\Controllers\DashboardController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/send-data-data', [DashboardController::class, 'sendNotification']);
Route::post("/data", [AppController::class, "dashboard"]);
Route::get("/hay", function() {
    echo "Ada";
});
