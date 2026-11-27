<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kecamatan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kota_id')->constrained('kota')->cascadeOnDelete();
            $table->string('nama');
            $table->timestamps();

            $table->unique(['kota_id', 'nama']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kecamatan');
    }
};
