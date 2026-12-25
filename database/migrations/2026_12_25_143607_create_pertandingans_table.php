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
        Schema::create('pertandingans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cabang_id')->constrained('cabang_lomba')->cascadeOnDelete();
            $table->foreignId('tim_a_id')->constrained('tim_atau_pesertas')->restrictOnDelete();
            $table->foreignId('tim_b_id')->nullable()->constrained('tim_atau_pesertas')->nullOnDelete();
            $table->dateTime('tanggal_tanding');
            $table->string('lokasi_lapangan', 150)->nullable();
            $table->unsignedInteger('skor_a')->nullable()->default(0);
            $table->unsignedInteger('skor_b')->nullable()->default(0);
            $table->enum('status_lomba', ['Terjadwal', 'Berlangsung', 'Selesai'])->default('Terjadwal');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pertandingans');
    }
};
