<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Drop the enum constraint and change to varchar
        DB::statement('ALTER TABLE financial_records MODIFY category VARCHAR(100) NOT NULL');
    }

    public function down(): void
    {
        // Revert if needed
    }
};
