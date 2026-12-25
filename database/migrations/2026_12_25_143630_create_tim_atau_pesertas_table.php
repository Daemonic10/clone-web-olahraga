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
        Schema::create('tim_atau_pesertas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_tim_peserta', 150);
            $table->string('asal_unit_daerah', 150)->nullable();
            $table->foreignId('cabang_id')->constrained('cabang_lomba')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tim_atau_pesertas');
    }
};
