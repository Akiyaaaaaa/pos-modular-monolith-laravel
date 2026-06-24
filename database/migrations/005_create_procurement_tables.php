<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('procurement_suppliers', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('name', 150);
            $table->string('contact_person', 100)->nullable();
            $table->string('phone_number', 50)->nullable();
            $table->timestamps();
        });

        Schema::create('procurement_purchase_orders', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('po_number', 50)->unique();
            $table->ulid('supplier_id')->index();
            $table->ulid('destination_outlet_id')->index();
            $table->enum('status', ['draft', 'submitted', 'partial_received', 'completed', 'cancelled']);
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->timestamps();

            $table->foreign('supplier_id')->references('id')->on('procurement_suppliers')->onDelete('cascade');
        });

        Schema::create('procurement_po_items', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('po_id')->index();
            $table->ulid('sku_id')->index();
            $table->decimal('ordered_qty', 12, 2);
            $table->decimal('received_qty', 12, 2)->default(0);
            $table->decimal('unit_cost', 15, 2);
            $table->timestamps();

            $table->foreign('po_id')->references('id')->on('procurement_purchase_orders')->onDelete('cascade');
        });

        Schema::create('procurement_goods_receipts', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('gr_number', 50)->unique();
            $table->ulid('po_id')->index();
            $table->ulid('received_by_user_id')->nullable();
            $table->timestamp('received_at')->nullable();
            $table->timestamps();

            $table->foreign('po_id')->references('id')->on('procurement_purchase_orders')->onDelete('cascade');
        });

        Schema::create('procurement_gr_items', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('gr_id')->index();
            $table->ulid('sku_id')->index();
            $table->decimal('accepted_qty', 12, 2);
            $table->decimal('rejected_qty', 12, 2)->default(0);
            $table->timestamps();

            $table->foreign('gr_id')->references('id')->on('procurement_goods_receipts')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('procurement_gr_items');
        Schema::dropIfExists('procurement_goods_receipts');
        Schema::dropIfExists('procurement_po_items');
        Schema::dropIfExists('procurement_purchase_orders');
        Schema::dropIfExists('procurement_suppliers');
    }
};
