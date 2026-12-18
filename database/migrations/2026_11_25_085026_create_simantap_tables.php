<?php

// database/migrations/2026_01_01_000001_create_simantap_tables.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // 1. Tabel Berkas Permohonan
        Schema::create('berkas_permohonan', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_berkas')->unique();
            $table->string('nama_pemohon');
            $table->string('jenis_layanan'); // Contoh: Pengukuran & Pemetaan, Pemecahan, dll.
            $table->string('desa');
            $table->string('kecamatan');
            $table->enum('status', ['Menunggu', 'Proses Ukur', 'Selesai'])->default('Menunggu');
            $table->timestamps();
        });

        // 2. Tabel Penugasan Ukur
        Schema::create('penugasan_ukur', function (Blueprint $table) {
            $table->id();
            $table->foreignId('berkas_id')->constrained('berkas_permohonan')->onDelete('cascade');
            $table->foreignId('petugas_id')->constrained('users')->onDelete('cascade'); // Juru Ukur
            $table->date('tanggal_penugasan');
            $table->text('catatan_lapangan')->nullable();
            $table->timestamps();
        });

        // 3. Tabel Bidang Tanah (Menyimpan data spasial koordinat/poligon)
        Schema::create('bidang_tanah', function (Blueprint $table) {
            $table->id();
            $table->foreignId('berkas_id')->constrained('berkas_permohonan')->onDelete('cascade');
            $table->string('nomor_pbt')->unique(); // Peta Bidang Tanah
            $table->decimal('luas_meter', 12, 2); // Luas dalam meter persegi
            // Kolom spasial MySQL untuk menyimpan poligon batas bidang tanah
            $table->polygon('koordinat_poligon')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bidang_tanah');
        Schema::dropIfExists('penugasan_ukur');
        Schema::dropIfExists('berkas_permohonan');
    }
};
