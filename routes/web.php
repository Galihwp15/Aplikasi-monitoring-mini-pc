<?php

use App\Http\Controllers\Auth\SignInController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\UbahPasswordController;
use Illuminate\Support\Facades\Route;

Route::get("/", [SignInController::class, "login"])->middleware("guest");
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
            Route::prefix("profil")->group(function() {
                Route::get("/", [ProfilController::class, "index"]);
                Route::get("/update", [ProfilController::class, "update"]);
            });
            Route::prefix("ubah-password")->group(function() {
                Route::get("/", [UbahPasswordController::class, "index"]);
                Route::post("/", [UbahPasswordController::class, "store"]);
            });
        });
    });
});
