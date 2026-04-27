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
        Schema::create('laporan_perencanaan_sehat', function (Blueprint $table) {
            $table->id('id_pokja4_bidang3');
            $table->uuid('uuid');

            $table->foreignId('id_user')->constrained('users_mobile')->cascadeOnDelete();

            $table->integer('J_Psubur');
            $table->integer('J_Wsubur');
            $table->integer('Kb_p');
            $table->integer('Kb_w');
            $table->integer('Kk_tbg');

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
        Schema::dropIfExists('laporan_perencanaan_sehat');
    }
};
