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
        Schema::create('teknisi_wilayah', function (Blueprint $table) {
            $table->uuid("id", 50)->primary();
            $table->string("users_id", 50);
            $table->string("wilayah_id", 50);
            $table->string("create_by", 50);
            $table->enum("approved", ["1", "0"])->default("0");
            $table->dateTime("tanggal_approved")->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teknisi_wilayah');
    }
};
