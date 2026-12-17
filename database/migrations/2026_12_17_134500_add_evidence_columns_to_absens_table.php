<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('absens', function (Blueprint $table) {
            $table->string('bukti_izin')->nullable()->after('opr');
            $table->text('alasan_perubahan')->nullable()->after('bukti_izin');
            $table->string('bukti_perubahan')->nullable()->after('alasan_perubahan');
        });
    }

    public function down(): void
    {
        Schema::table('absens', function (Blueprint $table) {
            $table->dropColumn(['bukti_izin', 'alasan_perubahan', 'bukti_perubahan']);
        });
    }
};
