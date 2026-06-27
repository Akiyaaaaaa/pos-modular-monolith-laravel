<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hr_departments', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('code', 50)->unique();
            $table->string('name', 100);
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('hr_positions', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('department_id')->index();
            $table->string('code', 50)->unique();
            $table->string('title', 100);
            $table->text('description')->nullable();
            $table->timestamps();

            $table->foreign('department_id')->references('id')->on('hr_departments')->onDelete('cascade');
        });

        Schema::create('hr_employees', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('outlet_id')->index();
            $table->ulid('position_id')->index();
            $table->string('employee_code', 50)->unique();
            $table->string('full_name', 150);
            $table->string('phone_number', 50)->nullable();
            $table->text('address')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->date('hire_date')->nullable();
            $table->string('photo_url', 255)->nullable();
            $table->timestamps();

            $table->foreign('position_id')->references('id')->on('hr_positions')->onDelete('cascade');
            $table->foreign('outlet_id')->references('id')->on('core_outlets')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hr_employees');
        Schema::dropIfExists('hr_positions');
        Schema::dropIfExists('hr_departments');
    }
};
