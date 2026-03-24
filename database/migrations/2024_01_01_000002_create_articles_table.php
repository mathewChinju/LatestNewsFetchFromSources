<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('source_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->string('link');
            $table->text('summary');
            $table->timestamp('published_at');
            $table->timestamps();
            
            $table->index('source_id');
            $table->index('published_at');
            $table->unique(['source_id', 'link']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
