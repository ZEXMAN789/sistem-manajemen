<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('management_structures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kader_id')->nullable()->constrained('kaders')->nullOnDelete();
            $table->string('nama_pengurus');
            $table->string('jabatan');
            $table->string('bidang')->default('Pengurus Harian');
            $table->string('periode', 30)->index();
            $table->unsignedInteger('urutan')->default(1)->index();
            $table->string('foto_path')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('management_structures');
    }
};
