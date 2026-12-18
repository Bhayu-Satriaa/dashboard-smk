<?php

use App\Support\Pii;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * MySQL membatasi panjang VARCHAR; ciphertext lebih panjang dari plaintext.
     * SQLite tidak membatasi panjang kolom, jadi migrasi ini hanya untuk MySQL.
     */
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        foreach (Pii::TABLES as $table => $cols) {
            if (! \Illuminate\Support\Facades\Schema::hasTable($table)) {
                continue;
            }
            $ada = \Illuminate\Support\Facades\Schema::getColumnListing($table);
            foreach (array_intersect($cols, $ada) as $col) {
                DB::statement("ALTER TABLE `{$table}` MODIFY `{$col}` TEXT NULL");
            }
        }
    }

    public function down(): void
    {
        // Tidak dikembalikan: data sudah terenkripsi.
    }
};
