<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('student_no')->nullable();
            $table->string('school_id')->nullable();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('course')->nullable();
            $table->string('dept')->nullable();
            $table->string('department')->nullable();
            $table->string('year_level')->nullable();
            $table->string('entry_date')->nullable();
            $table->enum('status', ['active','inactive','graduated'])->default('active');
            $table->boolean('archived')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};


