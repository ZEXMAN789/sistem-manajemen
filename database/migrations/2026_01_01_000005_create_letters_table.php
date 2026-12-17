<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('letters', function (Blueprint $table) {
            $table->id();
            $table->string('jenis_surat', 20)->index(); // masuk, keluar
            $table->string('nomor_surat')->index();
            $table->date('tanggal_surat')->index();
            $table->string('perihal');
            $table->string('asal_tujuan');
            $table->string('kategori_surat', 50)->default('Umum');
            $table->text('ringkasan')->nullable();
            $table->string('file_path')->nullable();
            $table->string('file_original_name')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('letters');
    }
};
