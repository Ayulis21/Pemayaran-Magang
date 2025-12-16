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
            $table->id();

            // Identitas utama
            $table->string('name');
            $table->string('username')->unique();
            $table->string('password');

            // Role pengguna
            $table->enum('role', ['admin', 'peserta'])
                ->default('dosen');

            // Kontak & data tambahan
            $table->string('email')->nullable();
            $table->string('wa_number')->nullable();
            $table->text('alamat_lengkap')->nullable();

            // Status akun
            $table->enum('status', ['active', 'nonactive'])
                ->default('active');

            // Auth
            $table->rememberToken();

            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
