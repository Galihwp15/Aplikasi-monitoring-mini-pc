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
        Schema::create('aktivitas_lupa_password', function (Blueprint $table) {
            $table->uuid("id", 50)->primary();
            $table->string("username", 100);
            $table->string("acc_by", 100)->nullable();
            $table->dateTime("tanggal");
            $table->enum("status", ["1", "0"]);
            $table->string("value_password", 100)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aktivitas_lupa_password');
    }
};
