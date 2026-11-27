<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('foto_venue', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venue_id')->constrained('venue')->cascadeOnDelete();
            $table->string('path');
            $table->unsignedTinyInteger('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('foto_venue');
    }
};
