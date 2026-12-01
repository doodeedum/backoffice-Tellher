<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('education_articles', function (Blueprint $table) {
            $table->id('article_id');
            $table->string('title', 255);
            $table->text('content');
            $table->string('category', 80);
            $table->timestamp('published_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('education_articles');
    }
};