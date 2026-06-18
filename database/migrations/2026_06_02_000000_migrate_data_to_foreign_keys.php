<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Migrate jurusan_id based on matching jurusan name
        DB::statement("
            UPDATE tbl_mahasiswa m
            INNER JOIN tbl_jurusan j ON m.jurusan = j.nama_jurusan
            SET m.jurusan_id = j.id
            WHERE m.jurusan IS NOT NULL AND m.jurusan != ''
        ");

        // Migrate prodi_id based on matching prodi name
        DB::statement("
            UPDATE tbl_mahasiswa m
            INNER JOIN tbl_prodi p ON m.prodi = p.nama_prodi
            SET m.prodi_id = p.id
            WHERE m.prodi IS NOT NULL AND m.prodi != ''
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reset FK columns to NULL
        DB::table('tbl_mahasiswa')->update([
            'jurusan_id' => null,
            'prodi_id' => null,
        ]);
    }
};
