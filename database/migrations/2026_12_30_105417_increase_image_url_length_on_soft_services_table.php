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
        Schema::table('soft_services', function (Blueprint $table) {
            $table->string('image_url', 2048)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $lengthFunction = DB::connection()->getDriverName() === 'sqlite' ? 'LENGTH' : 'CHAR_LENGTH';

        if (DB::table('soft_services')->whereRaw("{$lengthFunction}(image_url) > ?", [255])->exists()) {
            throw new RuntimeException('Cannot shorten service image URLs while values longer than 255 characters exist.');
        }

        Schema::table('soft_services', function (Blueprint $table) {
            $table->string('image_url')->nullable()->change();
        });
    }
};
