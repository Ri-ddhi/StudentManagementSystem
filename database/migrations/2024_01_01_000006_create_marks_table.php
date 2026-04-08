<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('marks', function (Blueprint $table) {
            $table->id('mark_id');
            $table->foreignId('enrollment_id')->constrained('enrollments', 'enrollment_id')->onDelete('cascade');
            $table->enum('exam_type', ['midterm', 'final', 'combined']);
            $table->decimal('marks_obtained', 5, 2)->check('marks_obtained >= 0 AND marks_obtained <= 100');
            $table->char('grade', 2)->nullable();
            $table->foreignId('recorded_by')->constrained('users', 'user_id');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('marks');
    }
};