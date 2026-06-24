<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crm_customers', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('phone_number', 20)->unique();
            $table->string('name', 150);
            $table->string('email', 150)->nullable();
            $table->decimal('current_points', 10, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('crm_loyalty_ledgers', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('customer_id')->index();
            $table->ulid('transaction_id')->nullable();
            $table->decimal('points_change', 10, 2);
            $table->string('description', 255);
            $table->timestamps();

            $table->foreign('customer_id')->references('id')->on('crm_customers')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crm_loyalty_ledgers');
        Schema::dropIfExists('crm_customers');
    }
};
