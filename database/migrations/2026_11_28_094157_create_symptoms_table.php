<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('symptoms', function (Blueprint $table) {
            $table->id('symptom_id');
            $table->string('symptom_name', 100);
            $table->text('description');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('symptoms');
    }
};