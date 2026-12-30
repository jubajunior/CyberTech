<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('customer_story_media', function (Blueprint $table) {
            $table->string('file_path', 2048)->nullable()->change();
            $table->string('media_url', 2048)->nullable()->after('file_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::table('customer_story_media')->whereNull('file_path')->exists()) {
            throw new RuntimeException('Cannot roll back remote story media while link-only media records exist.');
        }

        Schema::table('customer_story_media', function (Blueprint $table) {
            $table->dropColumn('media_url');
        });

        Schema::table('customer_story_media', function (Blueprint $table) {
            $table->string('file_path', 2048)->nullable(false)->change();
        });
    }
};
