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
        Schema::create('laporan_penghayatan_n_pengamalan', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid');

            $table->foreignId('id_user')->constrained('users_mobile')->cascadeOnDelete();

            $table->integer('jumlah_kel_simulasi1');
            $table->integer('jumlah_anggota1');
            $table->integer('jumlah_kel_simulasi2');
            $table->integer('jumlah_anggota2');
            $table->integer('jumlah_kel_simulasi3');
            $table->integer('jumlah_anggota3');
            $table->integer('jumlah_kel_simulasi4');
            $table->integer('jumlah_anggota4');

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
        Schema::dropIfExists('laporan_penghayatan_n_pengamalan');
    }
};
