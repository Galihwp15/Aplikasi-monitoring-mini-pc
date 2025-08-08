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
        Schema::create('notifikasi', function (Blueprint $table) {
            $table->uuid("id", 50)->primary();
            $table->string("nama_mini_pc");
            $table->string("wilayah_id", 50);
            $table->enum("tipe", ["kendala", "selesai", "sedang ditangani"]);
            $table->string("suhu", 50);
            $table->string("memori", 50);
            $table->string("hardisk", 50);
            $table->string("petugas_id", 50)->nullable();
            $table->dateTime("tanggal_notifikasi");
            $table->dateTime("tanggal_penanganan")->nullable();
            $table->dateTime("tanggal_solved")->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifikasi');
    }
};
