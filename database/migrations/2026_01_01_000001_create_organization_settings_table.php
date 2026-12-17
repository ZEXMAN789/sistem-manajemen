<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organization_settings', function (Blueprint $table) {
            $table->id();
            $table->string('nama_organisasi')->default('PC PMII Wonosobo');
            $table->string('tagline')->nullable();
            $table->text('deskripsi_singkat')->nullable();
            $table->longText('sejarah')->nullable();
            $table->text('visi')->nullable();
            $table->longText('misi')->nullable();
            $table->longText('tujuan_organisasi')->nullable();
            $table->string('periode_aktif')->default('2025-2026');
            $table->text('alamat')->nullable();
            $table->string('email')->nullable();
            $table->string('telepon')->nullable();
            $table->string('whatsapp')->nullable();
            $table->string('instagram')->nullable();
            $table->string('facebook')->nullable();
            $table->string('youtube')->nullable();
            $table->string('tiktok')->nullable();
            $table->string('website')->nullable();
            $table->string('logo_path')->nullable();
            $table->string('ketua_nama')->nullable();
            $table->string('ketua_jabatan')->default('Ketua Umum PC PMII Wonosobo');
            $table->string('sekretaris_nama')->nullable();
            $table->string('sekretaris_jabatan')->default('Sekretaris Umum PC PMII Wonosobo');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organization_settings');
    }
};
