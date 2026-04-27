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
        Schema::create('detail_pokja', function (Blueprint $table) {
            $table->string('id_detail_pokja')->primary();
            $table->string('bidang1');
            $table->string('bidang2');
            $table->string('bidang3');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_pokja');
    }
};
