<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kuis', function (Blueprint $table) {
            if (!Schema::hasColumn('kuis', 'waktu_selesai')) {
                $table->timestamp('waktu_selesai')->nullable()->after('waktu_mulai');
            }
            if (!Schema::hasColumn('kuis', 'is_dibuka')) {
                $table->boolean('is_dibuka')->default(true)->after('waktu_selesai');
            }
        });

        if (!Schema::hasTable('sesi_ujian')) {
            Schema::create('sesi_ujian', function (Blueprint $table) {
                $table->id();
                $table->integer('kuis_id');
                $table->integer('siswa_id');
                $table->string('status', 30)->default('sedang_mengerjakan');
                $table->timestamp('mulai_pada')->nullable();
                $table->timestamp('last_heartbeat_at')->nullable();
                $table->integer('sisa_detik')->nullable();
                $table->boolean('fokus_aktif')->default(true);
                $table->boolean('force_submit')->default(false);
                $table->string('force_submit_alasan', 255)->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->timestamps();

                $table->unique(['kuis_id', 'siswa_id']);
                $table->index(['kuis_id', 'status']);
                $table->foreign('kuis_id')->references('id')->on('kuis')->onDelete('cascade');
                $table->foreign('siswa_id')->references('id')->on('siswa')->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('sesi_ujian');

        Schema::table('kuis', function (Blueprint $table) {
            $cols = array_filter(['waktu_selesai', 'is_dibuka'], fn($c) => Schema::hasColumn('kuis', $c));
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
