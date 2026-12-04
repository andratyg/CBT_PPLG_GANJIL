<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tahap bisa ditautkan ke BAB materi, soal punya hint,
     * dan jawaban mencatat apakah siswa memakai hint atau melihat solusi (keduanya memotong XP).
     */
    public function up(): void
    {
        Schema::table('tahap_latihan', function (Blueprint $table) {
            $table->integer('bab_id')->nullable()->after('deskripsi');
            $table->foreign('bab_id')->references('id')->on('bab')->nullOnDelete();
        });

        Schema::table('soal_latihan', function (Blueprint $table) {
            $table->text('hint')->nullable()->after('kunci_jawaban');
        });

        Schema::table('jawaban_latihan', function (Blueprint $table) {
            $table->boolean('pakai_hint')->default(false)->after('jumlah_percobaan');
            $table->boolean('lihat_solusi')->default(false)->after('pakai_hint');
        });
    }

    public function down(): void
    {
        Schema::table('jawaban_latihan', function (Blueprint $table) {
            $table->dropColumn(['pakai_hint', 'lihat_solusi']);
        });

        Schema::table('soal_latihan', function (Blueprint $table) {
            $table->dropColumn('hint');
        });

        Schema::table('tahap_latihan', function (Blueprint $table) {
            $table->dropForeign(['bab_id']);
            $table->dropColumn('bab_id');
        });
    }
};
