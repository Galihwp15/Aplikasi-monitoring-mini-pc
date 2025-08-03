<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('aktifitas_akun', function (Blueprint $table) {
            $table->uuid("id", 50)->primary();
            $table->string("users_id", 50);
            $table->dateTime("tanggal_waktu");
            $table->enum("role", ["admin", "teknisi", "admincabang"]);
            $table->string("wilayah_id", 50)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aktifitas_akun');
    }
};
