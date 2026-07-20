<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration ini ditambah sebab model App\Models\Classroom (dan FK classroom_id
// dalam 2026_06_13_151052) guna table 'classrooms' tetapi tiada migration asal.
// Mesti wujud SEBELUM 2026_06_13_151052 yang buat constrained('classrooms').
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('classrooms')) {
            return;
        }

        Schema::create('classrooms', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->nullable();
            $table->string('age_group')->nullable();
            $table->integer('min_age')->nullable();
            $table->integer('max_age')->nullable();
            $table->integer('capacity')->default(0);
            $table->unsignedBigInteger('teacher_id')->nullable();
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->string('status')->default('active');
            $table->text('description')->nullable();
            $table->string('color')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('classrooms');
    }
};
