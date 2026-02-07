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
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('course_name');
            $table->foreignId('category_id')->constrained('categories')->nullable();
            $table->string('course_description')->nullable();
            $table->string('course_image')->nullable();
            $table->foreignId('instructor_id')->constrained('instructors')->nullable();
            $table->string('coruse_duration');
            $table->string('course_level');
            $table->string('course_price');
            $table->enum('course_type',['paid','unpaid'])->nullable();
            $table->string('status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
