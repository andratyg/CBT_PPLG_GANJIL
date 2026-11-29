<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * kunci_perangkat : token acak milik browser yang sedang memegang sesi ujian siswa.
     * jawaban_draf    : jawaban sementara yang dikirim lewat heartbeat (dipakai saat waktu habis).
     * dihentikan_pada : waktu sesi dihentikan (batas pelanggaran / paksa kumpul guru).
     */
    public function up(): void
    {
        Schema::table('sesi_ujian', function (Blueprint $table) {
            if (!Schema::hasColumn('sesi_ujian', 'kunci_perangkat')) {
                $table->string('kunci_perangkat', 64)->nullable()->after('ip_address');
            }
            if (!Schema::hasColumn('sesi_ujian', 'jawaban_draf')) {
                $table->longText('jawaban_draf')->nullable()->after('kunci_perangkat');
            }
            if (!Schema::hasColumn('sesi_ujian', 'dihentikan_pada')) {
                $table->timestamp('dihentikan_pada')->nullable()->after('jawaban_draf');
            }
        });
    }

    public function down(): void
    {
        Schema::table('sesi_ujian', function (Blueprint $table) {
            $cols = array_filter(
                ['kunci_perangkat', 'jawaban_draf', 'dihentikan_pada'],
                fn ($c) => Schema::hasColumn('sesi_ujian', $c)
            );
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
