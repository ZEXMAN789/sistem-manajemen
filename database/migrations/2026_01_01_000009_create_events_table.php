<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kegiatan');
            $table->string('slug')->unique();
            $table->longText('deskripsi');
            $table->dateTime('tanggal_kegiatan')->index();
            $table->dateTime('tanggal_selesai')->nullable();
            $table->string('lokasi');
            $table->string('gambar_path')->nullable();
            $table->string('status', 30)->default('Akan Datang')->index(); // Akan Datang, Berlangsung, Selesai, Dibatalkan
            $table->boolean('is_published')->default(true)->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
