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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // رقم الطلب
            $table->string('order_number')->unique();

            // الترابيزة
            $table->foreignId('table_id')
                ->constrained('tables')
                ->cascadeOnDelete();

            // المستخدم - اختياري لأن العميل ممكن يطلب بدون تسجيل دخول
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // حالة الطلب
            $table->string('status')->default('pending');

            // الأسعار
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->decimal('total', 10, 2)->default(0);

            // ملاحظات على الطلب
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};