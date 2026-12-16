<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan_absens', function (Blueprint $table) {
            $table->id();
            $table->string('tgl', 20);
            $table->date('tanggal');
            $table->string('kelas', 100);
            $table->string('status', 30)->default('nihil');
            $table->string('opr');
            $table->timestamps();

            $table->unique(['kelas', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_absens');
    }
};
