<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kolom_penilaian', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 150);
            $table->string('kategori', 50)->default('buku'); // buku, tugas_manual, portofolio, dll
            $table->string('rombel', 50)->nullable(); // null = semua rombel
            $table->integer('kkm')->default(75);
            $table->enum('tipe_tampilan', ['nilai_dan_ceklis', 'hanya_ceklis'])->default('hanya_ceklis');
            $table->integer('urutan')->default(0);
            $table->timestamps();
        });

        Schema::create('nilai_siswa_kolom', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kolom_penilaian_id')->constrained('kolom_penilaian')->cascadeOnDelete();
            $table->integer('siswa_id');
            $table->foreign('siswa_id')->references('id')->on('siswa')->cascadeOnDelete();
            $table->enum('status_ceklis', ['ceklis', 'kkm', 'silang'])->default('silang');
            $table->integer('skor')->nullable(); // opsional
            $table->string('catatan', 255)->nullable();
            $table->timestamps();

            $table->unique(['kolom_penilaian_id', 'siswa_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilai_siswa_kolom');
        Schema::dropIfExists('kolom_penilaian');
    }
};
