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
    Schema::create('prediksi', function (Blueprint $table) {
        $table->id();
        $table->foreignId('bahan_baku_id')->constrained('bahan_baku')->cascadeOnDelete();
        $table->string('periode');
        $table->decimal('hasil_prediksi', 12, 2);
        $table->date('tanggal_prediksi');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    Schema::dropIfExists('prediksi');
    }
};
