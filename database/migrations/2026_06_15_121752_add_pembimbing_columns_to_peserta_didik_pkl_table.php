<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peserta_didik_pkl', function (Blueprint $table) {
            $table->string('nama_pembimbing_1', 120)->nullable()->after('nama_industri');
            $table->string('nama_pembimbing_2', 120)->nullable()->after('nama_pembimbing_1');
        });
    }

    public function down(): void
    {
        Schema::table('peserta_didik_pkl', function (Blueprint $table) {
            $table->dropColumn(['nama_pembimbing_1', 'nama_pembimbing_2']);
        });
    }
};
