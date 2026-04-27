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
        Schema::create('laporan_umum', function (Blueprint $table) {
            $table->id('id_laporan_umum');
            $table->uuid('uuid');

            $table->foreignId('id_user')->constrained('users_mobile')->cascadeOnDelete();

            $table->integer('dusun_lingkungan');
            $table->integer('PKK_RW');
            $table->integer('PKK_RT');
            $table->integer('desa_wisma');
            $table->integer('KRT');
            $table->integer('KK');

            $table->integer('jiwa_laki');
            $table->integer('jiwa_perempuan');
            $table->integer('anggota_laki');
            $table->integer('anggota_perempuan');
            $table->integer('umum_laki');
            $table->integer('umum_perempuan');
            $table->integer('khusus_laki');
            $table->integer('khusus_perempuan');
            $table->integer('honorer_laki');
            $table->integer('honorer_perempuan');
            $table->integer('bantuan_laki');
            $table->integer('bantuan_perempuan');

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
        Schema::dropIfExists('laporan_umum');
    }
};
