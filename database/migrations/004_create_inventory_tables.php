<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_stocks', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('sku_id')->index();
            $table->ulid('outlet_id')->index();
            $table->decimal('available_qty', 12, 2)->default(0);
            $table->decimal('reserved_qty', 12, 2)->default(0);
            $table->timestamps();

            $table->unique(['sku_id', 'outlet_id']);
            $table->foreign('sku_id')->references('id')->on('catalog_product_skus')->onDelete('cascade');
            // Assuming outlet_id references core_outlets from identity module
        });

        Schema::create('inventory_mutations', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('sku_id')->index();
            $table->ulid('outlet_id')->index();
            $table->enum('mutation_type', ['sales', 'restock', 'void', 'transfer', 'adjustment']);
            $table->decimal('qty_change', 12, 2);
            $table->ulid('reference_id')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_mutations');
        Schema::dropIfExists('inventory_stocks');
    }
};
