<?php

use App\Events\TestWebSocket;
use App\Http\Controllers\AdminCabangController;
use App\Http\Controllers\AdminPusatController;
use App\Http\Controllers\Auth\SignInController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DataMiniPCController;
use App\Http\Controllers\PengajuanLupaPasswordController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\ProfilSayaController;
use App\Http\Controllers\TeknisiCabangController;
use App\Http\Controllers\UbahPasswordController;
use App\Http\Controllers\UsersWilayahController;
use App\Http\Controllers\WilayahController;
use Illuminate\Support\Facades\Route;

Route::post('/save-token', [DashboardController::class, 'saveToken']);
Route::post('/send-notification', [DashboardController::class, 'sendNotification']);

Route::get("/", [SignInController::class, "login"])->middleware("guest");

Route::prefix("lupa-password")->group(function () {
    Route::get("/", [PengajuanLupaPasswordController::class, "index"]);
    Route::post("/", [PengajuanLupaPasswordController::class, "store"]);
});

Route::prefix("apps")->group(function () {
    Route::group(["middleware" => ["guest"]], function () {
        Route::prefix("auth")->group(function () {
            Route::prefix("sign-in")->group(function () {
                Route::get("/", [SignInController::class, "login"]);
                Route::post("/", [SignInController::class, "postLogin"]);
            });
        });
    });

    Route::group(["middleware" => ["autentikasi"]], function () {
        Route::prefix("master")->group(function () {
            Route::get("/dashboard", [DashboardController::class, "dashboard"]);
            Route::get("/logout", [SignInController::class, "logout"]);
            Route::prefix("profil")->group(function () {
                Route::get("/", [ProfilController::class, "index"]);
                Route::get("/update", [ProfilController::class, "update"]);
            });
            Route::prefix("ubah-password")->group(function () {
                Route::get("/", [UbahPasswordController::class, "index"]);
                Route::post("/", [UbahPasswordController::class, "store"]);
            });

            Route::prefix("admin-pusat")->group(function () {
                Route::get("/", [AdminPusatController::class, "index"]);
                Route::post("/", [AdminPusatController::class, "store"]);
                Route::get("/{id}/edit", [AdminPusatController::class, "edit"]);
                Route::put("/{id}", [AdminPusatController::class, "update"]);
                Route::delete("/{id}", [AdminPusatController::class, "delete"]);
                Route::put("/{id}/change-status", [AdminPusatController::class, "change_status"]);
            });

            Route::prefix("admin-cabang")->group(function () {
                Route::get("/", [AdminCabangController::class, "index"]);
                Route::post("/", [AdminCabangController::class, "store"]);
                Route::get("/{id}/edit", [AdminCabangController::class, "edit"]);
                Route::put("/{id}", [AdminCabangController::class, "update"]);
                Route::delete("/{id}", [AdminCabangController::class, "delete"]);
                Route::put("/{id}/change-status", [AdminCabangController::class, "change_status"]);
            });

            Route::prefix("teknisi")->group(function () {
                Route::get("/", [TeknisiCabangController::class, "index"]);
                Route::post("/", [TeknisiCabangController::class, "store"]);
                Route::get("/{id}/edit", [TeknisiCabangController::class, "edit"]);
                Route::put("/{id}", [TeknisiCabangController::class, "update"]);
                Route::delete("/{id}", [TeknisiCabangController::class, "delete"]);
                Route::put("/{id}/change-status", [TeknisiCabangController::class, "change_status"]);
            });

            Route::prefix("wilayah")->group(function () {
                Route::get("/", [WilayahController::class, "index"]);
                Route::post("/", [WilayahController::class, "store"]);
                Route::get("/{id}/edit", [WilayahController::class, "edit"]);
                Route::put("/{id}", [WilayahController::class, "update"]);
                Route::delete("/{id}", [WilayahController::class, "delete"]);
                Route::put("/{id}/change-status", [WilayahController::class, "change_status"]);
            });

            Route::prefix("mini-pc")->group(function () {
                Route::get("/", [DataMiniPCController::class, "index"]);
                Route::post("/", [DataMiniPCController::class, "store"]);
                Route::get("/{id}/edit", [DataMiniPCController::class, "edit"]);
                Route::put("/{id}", [DataMiniPCController::class, "update"]);
                Route::delete("/{id}", [DataMiniPCController::class, "delete"]);
                Route::put("/{id}/change-status", [DataMiniPCController::class, "change_status"]);
            });

            Route::prefix("admin-wilayah")->group(function () {
                Route::get("/", [UsersWilayahController::class, "index"]);
                Route::post("/", [UsersWilayahController::class, "store"]);
                Route::get("/{id}/edit", [UsersWilayahController::class, "edit"]);
                Route::put("/{id}", [UsersWilayahController::class, "update"]);
                Route::delete("/{id}", [UsersWilayahController::class, "delete"]);
                Route::put("/{id}/change-status", [UsersWilayahController::class, "change_status"]);
            });

            Route::prefix("ubah-profil")->group(function () {
                Route::get("/", [ProfilSayaController::class, "index"]);
                Route::put("/{id}", [ProfilSayaController::class, "update"]);
            });

            Route::prefix("ubah-password")->group(function () {
                Route::get("/", [UbahPasswordController::class, "indexAdmin"]);
                Route::put("/{id}", [UbahPasswordController::class, "updateAdmin"]);
            });

            Route::prefix("pengajuan-password")->group(function() {
                Route::get("/", [PengajuanLupaPasswordController::class, "index_data"]);
                Route::get("/{id}/edit", [PengajuanLupaPasswordController::class, 'edit']);
                Route::put("/{id}", [PengajuanLupaPasswordController::class, "update"]);
            });

            Route::prefix("monitoring")->group(function () {
                Route::prefix("mini-pc")->group(function () {
                    Route::get("/{id}", function () {
                        return view("apps.master.monitoring.mini-pc.detail");
                    });
                });

                Route::prefix("riwayat-notifikasi")->group(function () {
                    Route::get("/", function () {
                        return view("apps.master.monitoring.riwayat-notifikasi.index");
                    });
                });
            });
        });

        Route::get("/logout", [SignInController::class, "logout"]);
    });
});
