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
        Schema::create('core_outlets', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('code', 20)->unique();
            $table->string('name', 100);
            $table->text('address');
            $table->timestamps();
        });

        Schema::create('hr_employees', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('outlet_id')->index();
            $table->string('employee_code', 50)->unique();
            $table->string('full_name', 150);
            $table->string('position', 100);
            $table->timestamps();
        });

        Schema::create('auth_users', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('employee_id')->nullable();
            $table->string('email', 150)->unique();
            $table->string('password', 255);
            $table->string('pos_pin', 255); // Original request "VARCHAR 6, hashed", using 255 to accommodate hash length
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('employee_id')->references('id')->on('hr_employees')->onDelete('set null');
        });

        Schema::create('auth_user_outlets', function (Blueprint $table) {
            $table->ulid('user_id');
            $table->ulid('outlet_id');
            
            $table->primary(['user_id', 'outlet_id']);
            $table->foreign('user_id')->references('id')->on('auth_users')->onDelete('cascade');
            $table->foreign('outlet_id')->references('id')->on('core_outlets')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('auth_user_outlets');
        Schema::dropIfExists('auth_users');
        Schema::dropIfExists('hr_employees');
        Schema::dropIfExists('core_outlets');
    }
};
