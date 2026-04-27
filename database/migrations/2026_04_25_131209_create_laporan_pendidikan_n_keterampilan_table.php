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
        Schema::create('laporan_pendidikan_n_keterampilan', function (Blueprint $table) {
            $table->id('id_pokja2_bidang1');
            $table->uuid('uuid');

            $table->foreignId('id_user')->constrained('users_mobile')->cascadeOnDelete();

            $table->integer('warga_buta');
            $table->integer('kel_belajarA');
            $table->integer('warga_belajarA');
            $table->integer('kel_belajarB');
            $table->integer('warga_belajarB');
            $table->integer('kel_belajarC');
            $table->integer('warga_belajarC');
            $table->integer('kel_belajarKF');
            $table->integer('warga_belajarKF');

            $table->integer('paud');
            $table->integer('taman_bacaan');
            $table->integer('jumlah_klp');
            $table->integer('jumlah_ibu_peserta');
            $table->integer('jumlah_ape');
            $table->integer('jumlah_kel_simulasi');

            $table->integer('KF');
            $table->integer('paud_tutor');
            $table->integer('BKB');
            $table->integer('koperasi');
            $table->integer('ketrampilan');
            $table->integer('LP3PKK');
            $table->integer('TP3PKK');
            $table->integer('damas_pkk');

            $table->text('catatan')->nullable();
            $table->string('status');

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
        Schema::dropIfExists('laporan_pendidikan_n_keterampilan');
    }
};
