<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('data_industri', function (Blueprint $table) {
            $table->string('file_csv', 255)->nullable()->after('no_telepon_industri');
        });
    }

    public function down(): void
    {
        Schema::table('data_industri', function (Blueprint $table) {
            $table->dropColumn('file_csv');
        });
    }
};
