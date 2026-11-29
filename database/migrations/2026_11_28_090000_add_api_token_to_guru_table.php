<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Kolom token REST API guru. Yang disimpan hanya hash SHA-256 (64 karakter),
     * token aslinya dikirim sekali saat login lewat POST /api/login.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('guru', 'api_token')) {
            Schema::table('guru', function (Blueprint $table) {
                $table->string('api_token', 64)->nullable()->unique()->after('password');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('guru', 'api_token')) {
            Schema::table('guru', function (Blueprint $table) {
                $table->dropUnique(['api_token']);
                $table->dropColumn('api_token');
            });
        }
    }
};
