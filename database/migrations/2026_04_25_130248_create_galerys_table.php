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
        Schema::create('galerys', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid');
            $table->foreignId('id_user')->constrained('users_mobile')->cascadeOnDelete();
            $table->text('deskripsi');
            $table->text('gambar');
            $table->string('pokja');
            $table->string('bidang');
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
        Schema::dropIfExists('galerys');
    }
};
