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
        Schema::table('grades', function (Blueprint $table) {
            $table->dropColumn(['subject_name', 'score', 'semester']);
            $table->string('tahun_ajaran')->nullable()->after('class_name');
            $table->json('bidang_studi')->nullable()->after('tahun_ajaran');
            $table->json('hafalan_surat')->nullable()->after('bidang_studi');
            $table->json('rekap')->nullable()->after('hafalan_surat');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('grades', function (Blueprint $table) {
            $table->dropColumn(['tahun_ajaran', 'bidang_studi', 'hafalan_surat', 'rekap']);
            $table->string('subject_name')->nullable();
            $table->integer('score')->nullable();
            $table->string('semester')->nullable();
        });
    }
};
