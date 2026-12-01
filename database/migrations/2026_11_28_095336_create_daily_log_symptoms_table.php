<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_log_symptoms', function (Blueprint $table) {
            $table->id('log_symptom_id');

            $table->foreignId('log_id')
                ->constrained('daily_logs', 'log_id')
                ->cascadeOnDelete();

            $table->foreignId('symptom_id')
                ->constrained('symptoms', 'symptom_id')
                ->cascadeOnDelete();

            $table->integer('severity_level');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_log_symptoms');
    }
};