<?php

use App\Http\Controllers\Auth\SignInController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view("apps.layouts.main");
});

Route::prefix("apps")->group(function() {
    Route::group(["middleware" => ["guest"]], function() {
        Route::prefix("auth")->group(function() {
            Route::prefix("sign-in")->group(function() {
                Route::get("/", [SignInController::class, "login"]);
                Route::post("/", [SignInController::class, "postLogin"]);
            });
        });
    });

    Route::group(["middleware" => ["autentikasi"]], function() {
        Route::prefix("master")->group(function() {
            Route::get("/dashboard", [DashboardController::class, "dashboard"]);
            Route::get("/logout", [SignInController::class, "logout"]);
        });
    });
});
