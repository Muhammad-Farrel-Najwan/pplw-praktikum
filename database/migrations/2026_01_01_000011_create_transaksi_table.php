<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('lapangan_id')->constrained('lapangan')->restrictOnDelete();
            $table->string('nama_customer');
            $table->string('kontak_customer')->nullable();
            $table->string('sumber')->default('online');
            $table->date('tanggal_main');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->unsignedTinyInteger('durasi_jam');
            $table->unsignedInteger('total_harga');
            $table->string('status')->default('pending');
            $table->text('catatan')->nullable();
            $table->timestamp('kedaluwarsa_pada')->nullable();
            $table->timestamps();

            $table->index(['lapangan_id', 'tanggal_main']);
            $table->index(['status', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
