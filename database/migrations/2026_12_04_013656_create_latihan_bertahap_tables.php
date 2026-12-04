<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Latihan bertahap: tahap dibuka berurutan, tiap tahap berisi soal pilihan ganda,
     * dan jawaban benar siswa memberi XP untuk peringkat.
     */
    public function up(): void
    {
        Schema::create('tahap_latihan', function (Blueprint $table) {
            $table->integer('id')->primary()->autoIncrement();
            $table->string('judul', 200);
            $table->text('deskripsi')->nullable();
            $table->integer('urutan')->default(1);
        });

        Schema::create('soal_latihan', function (Blueprint $table) {
            $table->integer('id')->primary()->autoIncrement();
            $table->integer('tahap_latihan_id');
            $table->foreign('tahap_latihan_id')->references('id')->on('tahap_latihan')->cascadeOnDelete();
            $table->text('pertanyaan');
            $table->string('pilihan_a', 255);
            $table->string('pilihan_b', 255);
            $table->string('pilihan_c', 255);
            $table->string('pilihan_d', 255);
            $table->string('kunci_jawaban', 1);
            $table->text('pembahasan')->nullable();
            $table->integer('xp')->default(10);
            $table->boolean('is_pengayaan')->default(false);
            $table->integer('urutan')->default(1);
        });

        Schema::create('jawaban_latihan', function (Blueprint $table) {
            $table->integer('id')->primary()->autoIncrement();
            $table->integer('siswa_id');
            $table->foreign('siswa_id')->references('id')->on('siswa')->cascadeOnDelete();
            $table->integer('soal_latihan_id');
            $table->foreign('soal_latihan_id')->references('id')->on('soal_latihan')->cascadeOnDelete();
            $table->string('jawaban', 1)->nullable();
            $table->boolean('is_benar')->default(false);
            $table->integer('jumlah_percobaan')->default(0);
            $table->integer('xp_didapat')->default(0);
            $table->dateTime('waktu_benar')->nullable();
            $table->unique(['siswa_id', 'soal_latihan_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jawaban_latihan');
        Schema::dropIfExists('soal_latihan');
        Schema::dropIfExists('tahap_latihan');
    }
};
