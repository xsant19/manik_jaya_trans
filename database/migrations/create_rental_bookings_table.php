<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('rental_bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vehicle_id')->constrained()->cascadeOnDelete();
            $table->foreignId('driver_id')->nullable()->constrained()->nullOnDelete();
            $table->date('date');
            $table->time('start_time');
            $table->enum('duration_type', ['full_day', 'half_day']);
            $table->string('pickup_location');
            $table->text('notes')->nullable();
            $table->integer('total_price');
            $table->enum('payment_status', ['pending','paid'])->default('pending');
            $table->enum('booking_status', [
                'pending','approved','on_trip','completed','canceled'
            ])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('rental_bookings');
    }
};
