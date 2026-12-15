<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Penilaian skor 1-5 dan bobot wawancara tidak dipakai lagi
        Schema::dropIfExists('sesi_skor');
        Schema::dropIfExists('skor_alternatif');
        Schema::dropIfExists('pedoman_skor');
        Schema::dropIfExists('bobot_wawancara');
        Schema::table('sesi', fn (Blueprint $table) => $table->dropColumn('sumber_bobot'));

        Schema::create('perbandingan_tempat', function (Blueprint $table) {
            $table->id();
            $this->kolom($table);
            $table->unique(['kriteria_id', 'alternatif_a_id', 'alternatif_b_id'], 'pt_unik');
        });

        Schema::create('sesi_perbandingan_tempat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sesi_id')->constrained('sesi')->cascadeOnDelete();
            $this->kolom($table);
            $table->unique(['sesi_id', 'kriteria_id', 'alternatif_a_id', 'alternatif_b_id'], 'spt_unik');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sesi_perbandingan_tempat');
        Schema::dropIfExists('perbandingan_tempat');
    }

    private function kolom(Blueprint $table): void
    {
        $table->foreignId('kriteria_id')->constrained('kriteria')->restrictOnDelete();
        $table->foreignId('alternatif_a_id')->constrained('alternatif')->cascadeOnDelete();
        $table->foreignId('alternatif_b_id')->constrained('alternatif')->cascadeOnDelete();
        $table->foreignId('dipilih_id')->nullable()->constrained('alternatif')->cascadeOnDelete();
        $table->unsignedTinyInteger('intensitas')->default(1); // skala Saaty 1-9
        $table->timestamps();
    }
};
