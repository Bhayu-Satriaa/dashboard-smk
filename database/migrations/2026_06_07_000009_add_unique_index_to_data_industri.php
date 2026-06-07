<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('data_industri', function (Blueprint $table) {
            $table->unique(['npsn', 'nama_industri']);
        });
    }

    public function down(): void
    {
        Schema::table('data_industri', function (Blueprint $table) {
            $table->dropUnique(['npsn', 'nama_industri']);
        });
    }
};
