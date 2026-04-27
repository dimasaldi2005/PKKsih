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
        Schema::create('rekap_tahunan_pokja4', function (Blueprint $table) {
            $table->id();
            $table->year('tahun');

            $table->foreignId('id_village')->constrained('village')->cascadeOnDelete();

            // ================= KESEHATAN =================
            $table->integer('kader_kesehatan')->default(0);
            $table->integer('gizi')->default(0);
            $table->integer('kesling')->default(0);
            $table->integer('phbs')->default(0);
            $table->integer('kb')->default(0);
            $table->integer('posyandu')->default(0);

            // ================= LINGKUNGAN =================
            $table->integer('jamban')->default(0);
            $table->integer('spal')->default(0);
            $table->integer('tps')->default(0);
            $table->integer('mck')->default(0);
            $table->integer('pdam')->default(0);
            $table->integer('sumur')->default(0);

            // ================= PERENCANAAN =================
            $table->integer('pus')->default(0);
            $table->integer('wus')->default(0);
            $table->integer('akseptor_kb_l')->default(0);
            $table->integer('akseptor_kb_p')->default(0);
            $table->integer('kk_tabungan')->default(0);
            $table->integer('kk_asuransi')->default(0);

            // ================= PROGRAM UNGGULAN =================
            $table->integer('gksttb_kesehatan')->default(0);
            $table->integer('gksttb_lingkungan')->default(0);
            $table->integer('gksttb_perencanaan')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rekap_tahunan_pokja4');
    }
};
