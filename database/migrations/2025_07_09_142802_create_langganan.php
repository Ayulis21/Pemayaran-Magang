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
        Schema::create('langganan', function (Blueprint $table) {
            $table->id();

            // Relasi
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('layanan_id')
                ->constrained('layanan')
                ->cascadeOnDelete();

            // Status langganan
            $table->enum('status', ['active', 'nonactive', 'pending', 'rejected'])
                ->default('pending');

            // Periode & durasi
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->integer('duration')->nullable();
            $table->integer('total_tagihan')->nullable();

            // Data peserta
            $table->string('nama_lengkap');
            $table->text('ttl');
            $table->string('jenis_kelamin');
            $table->text('alamat');
            $table->string('no_wa');
            $table->string('email');
            $table->string('pendidikan_terakhir');
            $table->string('instansi_pendidikan');
            $table->string('program_studi')->nullable();

            // File upload
            $table->string('scan_identitas');
            $table->string('cv');
            $table->string('surat_pengantar_magang')->nullable();
            $table->string('pas_foto')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('langganan');
    }
};
