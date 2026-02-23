<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_applications', function (Blueprint $table) {

            $table->id();

            // ✅ PERSONAL
            $table->string('name');
            $table->string('email');
            $table->string('phone');
            $table->string('parent_name')->nullable();
            $table->date('dob')->nullable();
            $table->string('gender')->nullable();
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('pincode')->nullable();

            // ✅ EDUCATION
            $table->string('qualification')->nullable();
            $table->string('course')->nullable();
            $table->string('college')->nullable();
            $table->string('year')->nullable();
            $table->string('marks')->nullable();
            $table->string('school10')->nullable();
            $table->string('marks10')->nullable();
            $table->string('school12')->nullable();
            $table->string('marks12')->nullable();

            // ✅ EXPERIENCE
            $table->string('position')->nullable();
            $table->string('company')->nullable();
            $table->string('location')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('experience')->nullable();
            $table->string('salary')->nullable();
            $table->text('description')->nullable();

            // ✅ FINAL
            $table->string('skills')->nullable();
            $table->string('languages')->nullable();
            $table->string('portfolio')->nullable();
            $table->string('preferred_location')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};