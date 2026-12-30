<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('soft_services', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('title');
            $table->string('image_url')->nullable()->after('description');
        });

        foreach (DB::table('soft_services')->orderBy('id')->get(['id', 'title']) as $service) {
            $baseSlug = Str::slug($service->title) ?: 'digital-service';
            $slug = $baseSlug;
            $suffix = 2;

            while (DB::table('soft_services')->where('slug', $slug)->exists()) {
                $slug = $baseSlug.'-'.$suffix;
                $suffix++;
            }

            DB::table('soft_services')->where('id', $service->id)->update(['slug' => $slug]);
        }

        Schema::table('soft_services', function (Blueprint $table) {
            $table->string('slug')->nullable(false)->unique()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('soft_services', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn(['slug', 'image_url']);
        });
    }
};
