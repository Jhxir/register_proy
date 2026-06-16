<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('period');
            $table->decimal('grade1', 4, 2)->nullable();
            $table->decimal('grade2', 4, 2)->nullable();
            $table->decimal('grade3', 4, 2)->nullable();
            $table->decimal('final_grade', 4, 2)->nullable();
            $table->text('observations')->nullable();
            $table->timestamps();
            $table->unique(['student_id', 'course_id', 'period']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};
