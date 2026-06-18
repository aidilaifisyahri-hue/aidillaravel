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
        // Ubah tbl_jurusan id dari bigint unsigned ke int signed
        DB::statement('ALTER TABLE tbl_jurusan MODIFY id INT NOT NULL AUTO_INCREMENT');

        // Ubah tbl_prodi id dari bigint unsigned ke int signed
        DB::statement('ALTER TABLE tbl_prodi MODIFY id INT NOT NULL AUTO_INCREMENT');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Ubah kembali ke bigint unsigned
        DB::statement('ALTER TABLE tbl_jurusan MODIFY id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT');
        
        DB::statement('ALTER TABLE tbl_prodi MODIFY id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT');
    }
};

