<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('financial_records', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['income', 'expense']);
            $table->string('category', 100);
            $table->decimal('amount', 10, 2);
            $table->text('description')->nullable();
            $table->foreignId('reservation_id')->nullable()->constrained('reservations');
            $table->foreignId('dining_order_id')->nullable()->constrained('dining_orders');
            $table->string('receipt_path')->nullable();
            $table->date('record_date');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('financial_records');
    }
};
