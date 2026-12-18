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
    Schema::create('bidang_tanah', function (Blueprint $table) {
        $table->id();
        // Hubungkan ke tabel berkas_permohonan
        $table->foreignId('berkas_id')->constrained('berkas_permohonan')->onDelete('cascade');
        $table->string('NIB')->nullable(); // Nomor Identifikasi Bidang
        $table->string('luas')->nullable();
        $table->text('koordinat')->nullable(); // Untuk menyimpan data geometri/koordinat peta
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bidang_tanah');
    }
};
