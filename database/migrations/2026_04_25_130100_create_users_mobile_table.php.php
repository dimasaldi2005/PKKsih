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
        Schema::create('users_mobile', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid');
            $table->string('phone_number', 20);
            $table->string('full_name');
            $table->string('password');
            $table->string('kode_otp');
            $table->string('status');
            $table->timestamps();

            $table->foreignId('id_subdistrict')->constrained('subdistrict')->cascadeOnDelete();
            $table->foreignId('id_village')->constrained('village')->cascadeOnDelete();
            $table->foreignId('id_role')->constrained('role_users_mobile')->cascadeOnDelete();
            $table->foreignId('id_organization')->constrained('role_organization')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users_mobile');
    }
};
