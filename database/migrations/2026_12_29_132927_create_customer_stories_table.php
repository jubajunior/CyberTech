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
        Schema::create('customer_stories', function (Blueprint $table) {
            $table->id();
            $table->string('title', 180);
            $table->string('slug')->unique();
            $table->string('customer_name', 120)->nullable();
            $table->string('product_name', 180)->nullable();
            $table->longText('body');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });

        Schema::create('customer_story_media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_story_id')->constrained()->cascadeOnDelete();
            $table->string('file_path', 2048);
            $table->string('media_type', 10);
            $table->string('alt_text', 180)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['customer_story_id', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_story_media');
        Schema::dropIfExists('customer_stories');
    }
};
