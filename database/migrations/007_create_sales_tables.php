<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales_orders', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('receipt_number', 50)->unique();
            $table->ulid('outlet_id')->index();
            $table->ulid('cashier_user_id')->index();
            $table->ulid('customer_id')->nullable()->index();
            $table->decimal('subtotal', 15, 2);
            $table->decimal('tax_amount', 15, 2)->default(0);
            $table->decimal('discount_amount', 15, 2)->default(0);
            $table->decimal('grand_total', 15, 2);
            $table->string('payment_method', 30);
            $table->enum('status', ['completed', 'voided', 'hold']);
            $table->timestamp('created_at')->index();
            $table->timestamp('updated_at')->nullable();
        });

        Schema::create('sales_order_items', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('order_id')->index();
            $table->ulid('sku_id')->index();
            $table->string('snapshot_product_name', 150);
            $table->jsonb('snapshot_attributes')->nullable();
            $table->decimal('qty', 12, 2);
            $table->decimal('unit_price', 15, 2);
            $table->decimal('subtotal', 15, 2);
            $table->timestamps();

            $table->foreign('order_id')->references('id')->on('sales_orders')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales_order_items');
        Schema::dropIfExists('sales_orders');
    }
};
