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
        Schema::create('archives', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('reservation_id')->nullable();
            $table->string('guest_first_name');
            $table->string('guest_last_name');
            $table->string('guest_phone');
            $table->string('room_number');
            $table->dateTime('check_in_date');
            $table->dateTime('check_out_date');
            $table->decimal('total_room_charge', 12, 2)->default(0);
            $table->integer('dining_orders_count')->default(0);
            $table->decimal('dining_orders_total', 12, 2)->default(0);
            $table->integer('transactions_count')->default(0);
            $table->decimal('transactions_total', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2);
            $table->dateTime('archived_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->foreign('reservation_id')
                ->references('id')
                ->on('reservations')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('archives');
    }
};
