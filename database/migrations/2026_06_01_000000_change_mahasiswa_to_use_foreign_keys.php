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
            // Tambah kolom foreign key ID untuk relasi (INT signed)
            if (!Schema::hasColumn('tbl_mahasiswa', 'jurusan_id')) {
                $table->integer('jurusan_id')->nullable()->after('no_hp');
                // Foreign key constraint
                $table->foreign('jurusan_id')
                    ->references('id')
                    ->on('tbl_jurusan')
                    ->onDelete('set null')
                    ->onUpdate('cascade');
            }
            if (!Schema::hasColumn('tbl_mahasiswa', 'prodi_id')) {
                $table->integer('prodi_id')->nullable()->after('jurusan_id');
                // Foreign key constraint
                $table->foreign('prodi_id')
                    ->references('id')
                    ->on('tbl_prodi')
                    ->onDelete('set null')
                    ->onUpdate('cascade');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tbl_mahasiswa', function (Blueprint $table) {
            // Drop columns (foreign keys akan otomatis terhapus)
            if (Schema::hasColumn('tbl_mahasiswa', 'jurusan_id')) {
                $table->dropColumn('jurusan_id');
            }
            if (Schema::hasColumn('tbl_mahasiswa', 'prodi_id')) {
                $table->dropColumn('prodi_id');
            }
        });
    }
};
