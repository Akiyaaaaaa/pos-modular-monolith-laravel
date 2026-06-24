<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('catalog_products', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('category_id')->index()->nullable();
            $table->string('name', 150);
            $table->text('description')->nullable();
            $table->boolean('has_variants')->default(false);
            $table->string('main_image_url', 255)->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('catalog_product_skus', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('product_id')->index();
            $table->string('sku_code', 50)->unique();
            $table->string('barcode', 50)->nullable()->index();
            $table->jsonb('attributes')->nullable();
            $table->decimal('price', 15, 2);
            $table->string('variant_image_url', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('product_id')->references('id')->on('catalog_products')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catalog_product_skus');
        Schema::dropIfExists('catalog_products');
    }
};
