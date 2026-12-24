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
        Schema::table('orders', function (Blueprint $table) {
            $table->string('division')->nullable()->after('shipping_address');
            $table->string('district')->nullable()->after('division');
            $table->string('area_type')->nullable()->after('district');
            $table->string('area_name')->nullable()->after('area_type');
            $table->string('house_street')->nullable()->after('area_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'division',
                'district',
                'area_type',
                'area_name',
                'house_street',
            ]);
        });
    }
};
