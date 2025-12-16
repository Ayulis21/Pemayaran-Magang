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
        Schema::create('tagihan', function (Blueprint $table) {
            $table->id();

            // Relasi ke langganan
            $table->foreignId('langganan_id')
                ->constrained('langganan')
                ->cascadeOnDelete();

            // Status pembayaran
            $table->enum('status', ['pending', 'success', 'canceled']);

            // Informasi pembayaran (opsional)
            // $table->string('payment_reference')->nullable();
            // $table->string('payment_url')->nullable();
            // $table->string('snap_token')->nullable();

            // Nominal tagihan
            $table->integer('nominal')->nullable();

            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tagihan');
    }
};
