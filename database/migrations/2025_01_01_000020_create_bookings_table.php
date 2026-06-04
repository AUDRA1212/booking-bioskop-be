<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('film_id')->constrained('films')->onDelete('cascade');
            $table->string('booking_code')->unique();
            $table->date('show_date');
            $table->string('show_time'); // e.g. "14:00"
            $table->json('seats');       // e.g. ["A1","A2"]
            $table->integer('total_seats');
            $table->decimal('total_price', 12, 2)->default(0);
            $table->string('status')->default('pending'); // pending, paid, cancelled
            $table->string('payment_method')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
