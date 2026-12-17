<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kaderisasi_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kader_id')->constrained('kaders')->cascadeOnDelete();
            $table->string('jenjang', 20); // MAPABA, PKD, PKL
            $table->string('status', 30)->default('Belum'); // Belum, Lulus
            $table->string('tahun_pelaksanaan', 10)->nullable();
            $table->string('lokasi_pelaksanaan')->nullable();
            $table->string('penyelenggara')->nullable();
            $table->string('nomor_sertifikat')->nullable();
            $table->timestamps();

            $table->unique(['kader_id', 'jenjang']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kaderisasi_histories');
    }
};
