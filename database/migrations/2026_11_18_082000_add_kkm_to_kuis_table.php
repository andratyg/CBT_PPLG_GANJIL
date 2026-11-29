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
        if (!Schema::hasColumn('kuis', 'kkm')) {
            Schema::table('kuis', function (Blueprint $table) {
                $table->integer('kkm')->default(75)->after('durasi_menit');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('kuis', 'kkm')) {
            Schema::table('kuis', function (Blueprint $table) {
                $table->dropColumn('kkm');
            });
        }
    }
};
