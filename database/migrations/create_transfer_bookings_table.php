<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('transfer_bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('transfer_id')->constrained('airport_transfers')->cascadeOnDelete();
            $table->date('date');
            $table->time('time');
            $table->string('pickup_location');
            $table->integer('total_price');
            $table->enum('status', ['pending','paid','completed','canceled'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('transfer_bookings');
    }
};
