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
        Schema::create('mini_pc', function (Blueprint $table) {
            $table->uuid("id", 50)->primary();
            $table->string("nama_mini_pc", 50);
            $table->enum("status", ["1", "0"])->default("1");
            $table->string("wilayah_id", 50);
            $table->dateTime("tanggal_pembelian");
            $table->text("spesifikasi")->nullable();
            $table->enum("is_kendala", ["1", "0", "2"])->default("0");
            $table->string("ip_address")->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mini_pc');
    }
};
