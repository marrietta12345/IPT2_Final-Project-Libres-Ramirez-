<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('faculty', function (Blueprint $table) {
            $table->id();
            $table->string('code')->nullable();
            $table->string('application_id')->nullable();
            $table->string('faculty_id')->nullable();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('department')->nullable();
            $table->text('assigned_courses')->nullable();
            $table->string('educational_background')->nullable();
            $table->string('date_hired')->nullable();
            $table->enum('status', ['active','inactive','graduated'])->default('active');
            $table->boolean('archived')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faculty');
    }
};


