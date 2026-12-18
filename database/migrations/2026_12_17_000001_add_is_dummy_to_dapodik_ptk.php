<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('dapodik_ptk', 'is_dummy')) {
            Schema::table('dapodik_ptk', function (Blueprint $table) {
                $table->boolean('is_dummy')->default(false)->index();
            });
        }

        try {
            $hasNpsnIndex = Schema::hasIndex('dapodik_ptk', ['npsn']);
        } catch (\Throwable) {
            $hasNpsnIndex = true; // anggap sudah ada bila tidak bisa dicek
        }
        if (!$hasNpsnIndex) {
            try {
                Schema::table('dapodik_ptk', function (Blueprint $table) {
                    $table->index('npsn');
                });
            } catch (\Throwable) {
                // index sudah ada (dibuat manual saat seed dummy PTK)
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('dapodik_ptk', 'is_dummy')) {
            try {
                Schema::table('dapodik_ptk', fn (Blueprint $table) => $table->dropIndex(['is_dummy']));
            } catch (\Throwable) {
            }
            Schema::table('dapodik_ptk', fn (Blueprint $table) => $table->dropColumn('is_dummy'));
        }
    }
};
