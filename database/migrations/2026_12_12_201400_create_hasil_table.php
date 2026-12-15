<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('hasil', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sesi_id')->constrained('sesi')->cascadeOnDelete();
            $table->foreignId('alternatif_id')->constrained('alternatif')->restrictOnDelete();
            $table->decimal('skor', 8, 6);
            $table->unsignedSmallInteger('peringkat');
            $table->json('rincian');
            $table->timestamps();
            $table->unique(['sesi_id', 'alternatif_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hasil');
    }
};
