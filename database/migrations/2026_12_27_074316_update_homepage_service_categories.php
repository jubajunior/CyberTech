<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $now = now();

        DB::table('categories')->where('slug', 'smart-home')->update([
            'is_active' => false,
            'updated_at' => $now,
        ]);

        $digitalServices = [
            'name' => 'Digital Services',
            'description' => 'Digital design, social media, and advertising services.',
            'is_active' => true,
            'sort_order' => 5,
            'updated_at' => $now,
        ];

        if (DB::table('categories')->where('slug', 'digital-services')->exists()) {
            DB::table('categories')->where('slug', 'digital-services')->update($digitalServices);

            return;
        }

        DB::table('categories')->insert([
            ...$digitalServices,
            'slug' => 'digital-services',
            'created_at' => $now,
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $now = now();

        DB::table('categories')->where('slug', 'digital-services')->update([
            'is_active' => false,
            'updated_at' => $now,
        ]);

        DB::table('categories')->where('slug', 'smart-home')->update([
            'is_active' => true,
            'updated_at' => $now,
        ]);
    }
};
