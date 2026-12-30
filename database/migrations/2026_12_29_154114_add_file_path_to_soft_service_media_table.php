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
        Schema::table('soft_service_media', function (Blueprint $table): void {
            $table->string('file_path', 2048)->nullable()->after('soft_service_id');
            $table->string('media_url', 2048)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::table('soft_service_media')->whereNotNull('file_path')->exists()) {
            throw new RuntimeException('Cannot roll back uploaded soft service media while file-backed records exist.');
        }

        Schema::table('soft_service_media', function (Blueprint $table): void {
            $table->dropColumn('file_path');
        });

        Schema::table('soft_service_media', function (Blueprint $table): void {
            $table->string('media_url', 2048)->nullable(false)->change();
        });
    }
};
