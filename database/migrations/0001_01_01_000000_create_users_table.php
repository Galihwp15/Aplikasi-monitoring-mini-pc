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
        Schema::create('users', function (Blueprint $table) {
            $table->uuid("id", 50)->primary();
            $table->string("nama", 150);
            $table->string("username", 100);
            $table->string('password');
            $table->enum("role", ["admin", "teknisi", "admincabang"]);
            $table->string("nomor_hp", 30)->nullable();
            $table->text("alamat")->nullable();
            $table->enum("status", ["1", "0"]);
            $table->string("created_by", 50)->nullable();
            $table->string("device_token", 100)->nullable();
            $table->timestamps();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
