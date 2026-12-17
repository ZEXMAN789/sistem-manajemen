<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('generated_letters', function (Blueprint $table) {
            $table->id();
            $table->string('jenis_template', 30)->index(); // undangan, permohonan, mandat, pemberitahuan
            $table->string('nomor_surat');
            $table->string('lampiran')->default('-');
            $table->string('perihal');
            $table->date('tanggal_surat');
            $table->string('tempat_surat')->default('Wonosobo');
            $table->string('tujuan_surat');
            $table->string('alamat_tujuan')->nullable();
            $table->longText('isi_surat');
            $table->json('detail_tambahan')->nullable();
            $table->string('nama_penandatangan_1');
            $table->string('jabatan_penandatangan_1');
            $table->string('nama_penandatangan_2')->nullable();
            $table->string('jabatan_penandatangan_2')->nullable();
            $table->foreignId('letter_id')->nullable()->constrained('letters')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('generated_letters');
    }
};
