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
        Schema::table('kuis', function (Blueprint $table) {
            if (!Schema::hasColumn('kuis', 'anti_contek')) {
                $table->boolean('anti_contek')->default(false)->after('tampilkan_nilai');
            }
            if (!Schema::hasColumn('kuis', 'maks_pelanggaran')) {
                $table->integer('maks_pelanggaran')->default(3)->after('anti_contek');
            }
            if (!Schema::hasColumn('kuis', 'acak_soal')) {
                $table->boolean('acak_soal')->default(false)->after('maks_pelanggaran');
            }
        });

        if (!Schema::hasTable('pelanggaran_kuis')) {
            Schema::create('pelanggaran_kuis', function (Blueprint $table) {
                $table->id();
                $table->integer('kuis_id');
                $table->integer('siswa_id');
                $table->string('jenis', 50);
                $table->string('keterangan', 255)->nullable();
                $table->timestamp('created_at')->useCurrent();

                $table->index(['kuis_id', 'siswa_id']);
                $table->foreign('kuis_id')->references('id')->on('kuis')->onDelete('cascade');
                $table->foreign('siswa_id')->references('id')->on('siswa')->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pelanggaran_kuis');

        Schema::table('kuis', function (Blueprint $table) {
            $cols = array_filter(['anti_contek', 'maks_pelanggaran', 'acak_soal'], fn($c) => Schema::hasColumn('kuis', $c));
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
