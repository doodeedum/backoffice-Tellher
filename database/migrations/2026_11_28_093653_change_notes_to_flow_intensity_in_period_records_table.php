<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE period_records
            CHANGE notes flow_intensity VARCHAR(30) NOT NULL
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE period_records
            CHANGE flow_intensity notes TEXT NULL
        ");
    }
};