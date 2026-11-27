<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lapangan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venue_id')->constrained('venue')->cascadeOnDelete();
            $table->foreignId('jenis_lapangan_id')->constrained('jenis_lapangan')->restrictOnDelete();
            $table->string('nama');
            $table->unsignedInteger('harga_per_jam');
            $table->string('foto')->nullable();
            $table->string('status')->default('aktif');
            $table->timestamps();

            $table->unique(['venue_id', 'nama']);
            $table->index(['jenis_lapangan_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lapangan');
    }
};
