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
        Schema::create('laporan_pengembangan_kehidupan', function (Blueprint $table) {
            $table->id('id_pokja2_bidang2');
            $table->uuid('uuid');

            $table->foreignId('id_user')->constrained('users_mobile')->cascadeOnDelete();

            $table->integer('jumlah_kelompok_pemula');
            $table->integer('jumlah_peserta_pemula');
            $table->integer('jumlah_kelompok_madya');
            $table->integer('jumlah_peserta_madya');
            $table->integer('jumlah_kelompok_utama');
            $table->integer('jumlah_peserta_utama');
            $table->integer('jumlah_kelompok_mandiri');
            $table->integer('jumlah_peserta_mandiri');
            $table->integer('jumlah_kelompok_hukum');
            $table->integer('jumlah_peserta_hukum');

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
        Schema::dropIfExists('laporan_pengembangan_kehidupan');
    }
};
