<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('alternatif', function (Blueprint $table) {
            $table->text('persyaratan')->nullable()->after('alamat');
            $table->string('kuota', 255)->nullable()->after('persyaratan');
            $table->string('periode', 255)->nullable()->after('kuota');
            // dibuka | belum_pasti | tidak_menerima
            $table->string('status_penerimaan', 20)->default('belum_pasti')->after('periode');
            $table->string('sumber_url', 500)->nullable()->after('status_penerimaan');
            $table->date('diverifikasi_at')->nullable()->after('sumber_url');
        });
    }

    public function down(): void
    {
        Schema::table('alternatif', function (Blueprint $table) {
            $table->dropColumn(['persyaratan', 'kuota', 'periode', 'status_penerimaan', 'sumber_url', 'diverifikasi_at']);
        });
    }
};
