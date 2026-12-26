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
        Schema::create('collaboration_partners', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('category', 100);
            $table->string('mark', 8);
            $table->string('logo_url', 2048)->nullable();
            $table->string('color', 20)->default('violet');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });

        $partners = [
            ['Northstar Labs', 'Technology', 'N', 'violet'],
            ['Apex Digital', 'Digital', 'A', 'indigo'],
            ['Nova Commerce', 'Commerce', 'N', 'fuchsia'],
            ['Vertex Solutions', 'Solutions', 'V', 'blue'],
            ['BrightPath', 'Education', 'B', 'amber'],
            ['Skyline Tech', 'Cloud', 'S', 'cyan'],
            ['GreenLeaf', 'Sustainability', 'G', 'emerald'],
            ['Orbit Systems', 'Systems', 'O', 'rose'],
            ['Quantum Works', 'Innovation', 'Q', 'slate'],
            ['Pulse Studio', 'Creative', 'P', 'orange'],
        ];

        foreach ($partners as $sortOrder => [$name, $category, $mark, $color]) {
            DB::table('collaboration_partners')->insert([
                'name' => $name,
                'category' => $category,
                'mark' => $mark,
                'color' => $color,
                'sort_order' => $sortOrder,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('collaboration_partners');
    }
};
