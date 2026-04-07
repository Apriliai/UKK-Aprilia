<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void 
    {
        Schema::table('input_aspirasi', function (Blueprint $table) {
            if (!Schema::hasColumn('input_aspirasi', 'status')) {
                $table->enum('status', ['Menunggu', 'Proses', 'Selesai'])->default('Menunggu')->after('ket');
            }
            if (!Schema::hasColumn('input_aspirasi', 'feedback')) {
                $table->text('feedback')->nullable()->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('input_aspirasi', function (Blueprint $table) {
            if (Schema::hasColumn('input_aspirasi', 'feedback')) {
                $table->dropColumn('feedback');
            }
            if (Schema::hasColumn('input_aspirasi', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};
