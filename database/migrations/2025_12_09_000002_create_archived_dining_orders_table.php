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
        Schema::create('archived_dining_orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('dining_order_id')->nullable();
            $table->string('order_code');
            $table->string('guest_first_name')->nullable();
            $table->string('guest_last_name')->nullable();
            $table->json('items_json');
            $table->decimal('total_amount', 12, 2);
            $table->dateTime('archived_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->foreign('dining_order_id')
                ->references('id')
                ->on('dining_orders')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('archived_dining_orders');
    }
};
