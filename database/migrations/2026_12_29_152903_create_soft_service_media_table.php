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
        Schema::create('soft_service_media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('soft_service_id')->constrained()->cascadeOnDelete();
            $table->string('media_url', 2048);
            $table->string('media_type', 10);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['soft_service_id', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('soft_service_media');
    }
};
