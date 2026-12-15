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
        Schema::create('perbandingan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sesi_id')->constrained('sesi')->cascadeOnDelete();
            $table->foreignId('kriteria_a_id')->constrained('kriteria')->restrictOnDelete();
            $table->foreignId('kriteria_b_id')->constrained('kriteria')->restrictOnDelete();
            $table->foreignId('dipilih_id')->nullable()->constrained('kriteria')->restrictOnDelete();
            $table->unsignedTinyInteger('intensitas')->default(1);
            $table->timestamps();
            $table->unique(['sesi_id', 'kriteria_a_id', 'kriteria_b_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perbandingan');
    }
};
