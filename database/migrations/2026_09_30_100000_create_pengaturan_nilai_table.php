<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaturan_nilai', function (Blueprint $table) {
            $table->id();
            $table->string('header_tugas', 150)->default('LATIHAN & TUGAS LMS');
            $table->integer('bobot_tugas')->default(40);
            $table->boolean('pakai_bobot_tugas')->default(true);
            $table->string('header_kuis', 150)->default('KUIS & UJIAN LMS');
            $table->integer('bobot_kuis')->default(60);
            $table->boolean('pakai_bobot_kuis')->default(true);
            $table->string('header_manual', 150)->default('TUGAS BUKU & PENILAIAN MANUAL');
            $table->json('kategori_kustom')->nullable();
            $table->integer('bobot_manual')->default(0);
            $table->boolean('pakai_bobot_manual')->default(false);
            $table->json('alias_tugas')->nullable(); // {"1": "T1 (HTML)", "2": "T2 (CSS)"}
            $table->json('alias_kuis')->nullable();  // {"1": "K1 (Dasar)", "2": "UTS"}
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturan_nilai');
    }
};
