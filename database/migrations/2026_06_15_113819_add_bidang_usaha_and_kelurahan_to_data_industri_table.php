<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('data_industri', function (Blueprint $table) {
            $table->string('bidang_usaha', 150)->nullable()->after('nama_industri');
            $table->string('kelurahan', 80)->nullable()->after('alamat_industri');
        });
    }

    public function down(): void
    {
        Schema::table('data_industri', function (Blueprint $table) {
            $table->dropColumn(['bidang_usaha', 'kelurahan']);
        });
    }
};
