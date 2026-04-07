<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('input_aspirasi', function (Blueprint $table) {
            $table->dropForeign(['nis']);
        });

        Schema::table('siswa', function (Blueprint $table) {
            $table->bigInteger('nis')->change();
        });

        Schema::table('input_aspirasi', function (Blueprint $table) {
            $table->bigInteger('nis')->change();
            $table->foreign('nis')
                  ->references('nis')
                  ->on('siswa')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('input_aspirasi', function (Blueprint $table) {
            $table->dropForeign(['nis']);
        });

        Schema::table('siswa', function (Blueprint $table) {
            $table->integer('nis')->change();
        });

        Schema::table('input_aspirasi', function (Blueprint $table) {
            $table->integer('nis')->change();
            $table->foreign('nis')
                  ->references('nis')
                  ->on('siswa')
                  ->onDelete('cascade');
        });
    }
};