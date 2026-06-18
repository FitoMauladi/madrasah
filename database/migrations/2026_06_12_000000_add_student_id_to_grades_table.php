<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('grades', function (Blueprint $table) {
            $table->foreignId('student_id')->nullable()->after('id')
                ->constrained('students')->nullOnDelete();
        });

        // Backfill data lama: cocokkan student_name -> students.id
        $students = DB::table('students')->select('id', 'name')->get();
        foreach ($students as $s) {
            DB::table('grades')
                ->whereNull('student_id')
                ->where('student_name', $s->name)
                ->update(['student_id' => $s->id]);
        }
    }

    public function down(): void
    {
        Schema::table('grades', function (Blueprint $table) {
            $table->dropConstrainedForeignId('student_id');
        });
    }
};
