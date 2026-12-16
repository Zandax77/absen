<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('bks', function (Blueprint $table) {
            if (!Schema::hasColumn('bks', 'kelas')) {
                $table->text('kelas')->nullable()->after('nama');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bks', function (Blueprint $table) {
            if (Schema::hasColumn('bks', 'kelas')) {
                $table->dropColumn('kelas');
            }
        });
    }
};
