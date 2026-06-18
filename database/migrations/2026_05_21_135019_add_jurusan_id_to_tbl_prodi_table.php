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
        if (!Schema::hasColumn('tbl_prodi', 'jurusan_id')) {
            Schema::table('tbl_prodi', function (Blueprint $table) {
                $table->integer('jurusan_id')->after('nama_prodi');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('tbl_prodi', 'jurusan_id')) {
            Schema::table('tbl_prodi', function (Blueprint $table) {
                $table->dropColumn('jurusan_id');
            });
        }
    }
};
