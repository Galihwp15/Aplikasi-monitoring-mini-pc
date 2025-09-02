<?php

use App\Http\Controllers\AppController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DataMiniPCController;
use App\Http\Controllers\RiwayatNotifikasiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/update-ip', [DataMiniPCController::class, 'updateIp']);
Route::get('/mini-pc/reset/{id}', [DataMiniPCController::class, 'resetStatus']);

Route::post("/iot-data", [RiwayatNotifikasiController::class, "postData"]);
