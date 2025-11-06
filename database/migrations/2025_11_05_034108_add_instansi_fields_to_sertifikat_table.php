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
        Schema::table('sertifikat', function (Blueprint $table) {
            $table->string('nama_instansi')->default('Dinas Komunikasi, Informatika dan Statistik Provinsi NTB')->after('tanggal_selesai_magang');
            $table->string('lokasi_instansi')->default('Mataram')->after('nama_instansi');
            $table->string('kepala_dinas')->default('H. Yusron Hadi, S.T., M.UM')->after('lokasi_instansi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sertifikat', function (Blueprint $table) {
            $table->dropColumn(['nama_instansi', 'lokasi_instansi', 'kepala_dinas']);
        });
    }
};
