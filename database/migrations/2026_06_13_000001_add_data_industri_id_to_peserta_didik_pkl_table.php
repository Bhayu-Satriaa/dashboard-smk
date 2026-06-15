<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peserta_didik_pkl', function (Blueprint $table) {
            $table->unsignedBigInteger('data_industri_id')->nullable()->after('nama_industri');
            $table->foreign('data_industri_id')
                  ->references('id')
                  ->on('data_industri')
                  ->onUpdate('cascade')
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('peserta_didik_pkl', function (Blueprint $table) {
            $table->dropForeign(['data_industri_id']);
            $table->dropColumn('data_industri_id');
        });
    }
};
