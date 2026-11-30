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
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();

            // الطلب
            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            // المنتج
            $table->foreignId('product_id')
                ->constrained('products')
                ->cascadeOnDelete();

            // الكمية
            $table->unsignedInteger('quantity');

            // سعر المنتج وقت إنشاء الطلب
            $table->decimal('unit_price', 10, 2);

            // إجمالي سعر هذا المنتج
            $table->decimal('total_price', 10, 2);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};