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
        Schema::create('laporan_pangan', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid');

            $table->foreignId('id_user')->constrained('users_mobile')->cascadeOnDelete();

            $table->integer('beras');
            $table->integer('non_beras');
            $table->integer('peternakan');
            $table->integer('perikanan');
            $table->integer('warung_hidup');
            $table->integer('lumbung_hidup');
            $table->integer('toga');
            $table->integer('tanaman_keras');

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
        Schema::dropIfExists('laporan_pangan');
    }
};
