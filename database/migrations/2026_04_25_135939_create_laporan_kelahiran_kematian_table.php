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
        Schema::create('laporan_kelahiran_kematian', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid');

            // RELASI
            $table->foreignId('id_user')->constrained('users_mobile')->cascadeOnDelete();
            $table->foreignId('id_village')->constrained('village')->cascadeOnDelete();

            // PERIODE
            $table->year('tahun');
            $table->tinyInteger('bulan');

            // WILAYAH
            $table->string('nama_dusun');

            // ================= JUMLAH =================
            $table->integer('rw');
            $table->integer('rt');
            $table->integer('dasa_wisma');

            // ================= IBU =================
            $table->integer('ibu_hamil');
            $table->integer('melahirkan');
            $table->integer('nifas');
            $table->integer('ibu_meninggal');

            // ================= BAYI =================
            $table->integer('lahir_l');
            $table->integer('lahir_p');

            $table->integer('akte_ada');
            $table->integer('akte_tidak');

            $table->integer('bayi_meninggal_l');
            $table->integer('bayi_meninggal_p');

            // ================= BALITA =================
            $table->integer('balita_meninggal_l');
            $table->integer('balita_meninggal_p');

            // ================= LAIN =================
            $table->text('keterangan')->nullable();

            $table->timestamps();

            $table->foreignId('id_role')->constrained('role_users_mobile')->cascadeOnDelete();
            $table->foreignId('id_organization')->constrained('role_organization')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_kelahiran_kematian');
    }
};
