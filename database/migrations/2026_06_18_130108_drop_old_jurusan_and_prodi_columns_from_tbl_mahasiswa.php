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
        Schema::table('tbl_mahasiswa', function (Blueprint $table) {
            if (Schema::hasColumn('tbl_mahasiswa', 'jurusan')) {
                $table->dropColumn('jurusan');
            }
            if (Schema::hasColumn('tbl_mahasiswa', 'prodi')) {
                $table->dropColumn('prodi');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tbl_mahasiswa', function (Blueprint $table) {
            $table->string('jurusan')->nullable()->after('no_hp');
            $table->string('prodi')->nullable()->after('jurusan');
        });
    }
};
