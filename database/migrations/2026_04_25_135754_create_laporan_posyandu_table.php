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
        Schema::create('laporan_posyandu', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid');

            // RELASI
            $table->foreignId('id_user')->constrained('users_mobile')->cascadeOnDelete();
            $table->foreignId('id_village')->constrained('village')->cascadeOnDelete();

            // PERIODE
            $table->year('tahun');
            $table->tinyInteger('bulan');

            // IDENTITAS
            $table->string('nama_posyandu');

            // ================= DATA UTAMA =================
            $table->integer('ibu_hamil');
            $table->integer('diperiksa');
            $table->integer('tablet_tambah_darah');
            $table->integer('ibu_menyusui');

            // ================= KB =================
            $table->integer('kondom')->default(0);
            $table->integer('pil')->default(0);
            $table->integer('implant')->default(0);
            $table->integer('mop')->default(0);
            $table->integer('mow')->default(0);
            $table->integer('iud')->default(0);
            $table->integer('suntikan')->default(0);
            $table->integer('lain_lain_kb')->default(0);

            // ================= BALITA =================
            $table->integer('balita_l');
            $table->integer('balita_p');

            $table->integer('punya_kia_l');
            $table->integer('punya_kia_p');

            $table->integer('datang_l');
            $table->integer('datang_p');

            $table->integer('naik_l');
            $table->integer('naik_p');

            $table->integer('vit_a_l');
            $table->integer('vit_a_p');

            $table->integer('pmt_l');
            $table->integer('pmt_p');

            // ================= IMUNISASI =================
            $table->integer('imunisasi_tt_1');
            $table->integer('imunisasi_tt_2');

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
        Schema::dropIfExists('laporan_posyandu');
    }
};
