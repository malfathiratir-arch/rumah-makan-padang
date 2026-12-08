<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code')->unique();
            $table->foreignId('table_id')->constrained('tables')->cascadeOnDelete();
            $table->date('reservation_date');
            $table->string('time_slot', 10); // Format HH:MM
            $table->unsignedSmallInteger('duration_minutes')->default(90);
            $table->unsignedTinyInteger('guest_count');
            $table->string('customer_name');
            $table->string('whatsapp_number', 30);
            $table->text('notes')->nullable();
            $table->string('status', 20)->default('confirmed'); // confirmed, seated, completed, cancelled
            $table->timestamps();

            $table->index(['reservation_date', 'time_slot', 'status']);
            $table->index(['table_id', 'reservation_date', 'time_slot']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
