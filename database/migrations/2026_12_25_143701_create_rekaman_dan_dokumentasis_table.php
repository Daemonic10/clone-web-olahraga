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
        Schema::create('rekaman_dan_dokumentasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cabang_id')->constrained('cabang_lomba')->cascadeOnDelete();
            $table->foreignId('pertandingan_id')->nullable()->constrained('pertandingans')->nullOnDelete();
            $table->enum('jenis_media', ['Video Siaran Ulang', 'Album Foto']);
            $table->string('judul_media', 200);
            $table->date('tanggal_media')->nullable();
            $table->string('url_media', 500);
            $table->string('url_thumbnail', 500)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rekaman_dan_dokumentasis');
    }
};
