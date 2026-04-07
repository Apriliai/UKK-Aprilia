<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('admin', 'email')) {
            Schema::table('admin', function (Blueprint $table) {
                $table->string('email')->unique()->after('username');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('admin', 'email')) {
            Schema::table('admin', function (Blueprint $table) {
                $table->dropColumn('email');
            });
        }
    }
};