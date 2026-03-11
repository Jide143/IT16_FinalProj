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
            $table->string('reservation_code')->unique();
            $table->string('guest_first_name');
            $table->string('guest_last_name');
            $table->string('guest_phone')->unique(); // 09XXXXXXXXXX format
            $table->foreignId('room_id')->constrained('rooms');
            $table->dateTime('check_in');
            $table->dateTime('check_out');
            $table->integer('number_of_guests');
            $table->integer('extra_persons')->default(0);
            $table->decimal('room_rate', 10, 2);
            $table->decimal('extra_person_charge', 10, 2)->default(0);
            $table->decimal('total_amount', 10, 2);
            $table->decimal('downpayment', 10, 2);
            $table->decimal('remaining_balance', 10, 2);
            $table->enum('payment_method', ['cash', 'gcash'])->default('cash');
            $table->string('gcash_reference')->nullable();
            $table->enum('status', ['reserved', 'checked_in', 'checked_out', 'cancelled'])->default('reserved');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
