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
        Schema::create('klasemens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tim_peserta_id')->unique()->constrained('tim_atau_pesertas')->cascadeOnDelete();
            $table->unsignedInteger('emas')->default(0);
            $table->unsignedInteger('perak')->default(0);
            $table->unsignedInteger('perunggu')->default(0);
            $table->timestamps();

            $table->unique(['cabang_id', 'tim_peserta_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('klasemens');
    }
};
