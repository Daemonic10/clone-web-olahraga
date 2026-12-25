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
        Schema::create('komentar_dukungans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pengirim', 100);
            $table->string('asal_unit_daerah', 150)->nullable();
            $table->text('isi_pesan');
            $table->enum('status_tampil', ['Tampil', 'Disembunyikan'])->default('Tampil');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('komentar_dukungans');
    }
};
