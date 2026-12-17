<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kaders', function (Blueprint $table) {
            $table->id();
            $table->string('nim', 50)->unique();
            $table->string('nama_lengkap');
            $table->string('jenis_kelamin', 20); // Laki-laki / Perempuan
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->text('alamat');
            $table->string('nomor_telepon', 30);
            $table->string('email')->nullable();
            $table->string('asal_universitas');
            $table->string('fakultas')->index();
            $table->string('komisariat')->index();
            $table->string('jenjang_kaderisasi', 30)->default('MAPABA')->index(); // Calon Kader, MAPABA, PKD, PKL
            $table->unsignedSmallInteger('tahun_masuk')->index();
            $table->string('foto_path')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kaders');
    }
};
