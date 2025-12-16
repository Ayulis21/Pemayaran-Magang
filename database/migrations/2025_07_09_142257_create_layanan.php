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
        Schema::create('layanan', function (Blueprint $table) {
            $table->id();

            // Informasi layanan
            $table->string('name');
            $table->text('description');
            $table->integer('price');

            // Tipe & durasi layanan
            $table->enum('type', ['monthly', 'daily', 'yearly', 'weekly'])
                ->default('monthly');

            $table->integer('duration')->nullable();
            $table->date('date_start')->nullable();

            // Informasi pendaftaran
            $table->enum('status_registration', ['open', 'closed'])
                ->default('open');

            // Rekening tujuan (manual payment)
            $table->string('rek_tujuan')->nullable();

            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('layanan');
    }
};
