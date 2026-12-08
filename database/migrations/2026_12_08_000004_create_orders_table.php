<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->string('order_type', 20)->default('pickup'); // pickup, dine_in, delivery
            $table->string('customer_name');
            $table->string('whatsapp_number', 30);
            $table->string('pickup_time', 100);
            $table->text('delivery_address')->nullable();
            $table->text('notes')->nullable();
            $table->unsignedInteger('total_portions');
            $table->unsignedBigInteger('total_amount');
            $table->string('status', 20)->default('new'); // new, processing, ready, completed, cancelled
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
