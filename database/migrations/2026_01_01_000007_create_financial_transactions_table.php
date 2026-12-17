<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('financial_transactions', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal_transaksi')->index();
            $table->string('jenis_transaksi', 20)->index(); // pemasukan, pengeluaran
            $table->string('kategori', 100)->index();
            $table->string('keterangan');
            $table->decimal('nominal', 15, 2);
            $table->string('bukti_path')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('financial_transactions');
    }
};
