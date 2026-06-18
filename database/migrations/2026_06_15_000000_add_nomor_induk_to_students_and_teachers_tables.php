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
        Schema::table('students', function (Blueprint $table) {
            $table->string('nomor_induk')->nullable()->unique()->after('name');
        });

        Schema::table('teachers', function (Blueprint $table) {
            $table->string('nomor_induk')->nullable()->unique()->after('name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropUnique(['nomor_induk']);
            $table->dropColumn('nomor_induk');
        });

        Schema::table('teachers', function (Blueprint $table) {
            $table->dropUnique(['nomor_induk']);
            $table->dropColumn('nomor_induk');
        });
    }
};
