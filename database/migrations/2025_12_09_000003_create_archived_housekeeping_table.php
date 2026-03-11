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
        Schema::create('archived_housekeepings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('maintenance_request_id')->nullable();
            $table->string('request_code');
            $table->string('room_number');
            $table->string('type');
            $table->text('description')->nullable();
            $table->string('priority');
            $table->string('assigned_to_name')->nullable();
            $table->text('completion_notes')->nullable();
            $table->dateTime('archived_at')->nullable();
            $table->timestamps();
            
            $table->foreign('maintenance_request_id')
                ->references('id')
                ->on('maintenance_requests')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('archived_housekeepings');
    }
};
