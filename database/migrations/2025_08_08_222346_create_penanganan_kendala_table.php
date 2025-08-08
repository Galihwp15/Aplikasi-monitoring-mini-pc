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
        Schema::create('penanganan_kendala', function (Blueprint $table) {
            $table->uuid("id", 50)->primary();
            $table->string("mini_pc_id", 50);
            $table->string("wilayah_id", 50);
            $table->string("notifikasi_id", 50);
            $table->enum("status_penanganan", ["pending", "solved"]);
            $table->string("teknisi_id", 50);
            $table->dateTime("tanggal_penanganan");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penanganan_kendala');
    }
};
