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
            $table->string('courier')->nullable()->after('shipping');
            $table->string('tracking_number')->nullable()->after('courier');
            $table->string('shipment_status')->default('not_shipped')->after('tracking_number');
            $table->timestamp('shipped_at')->nullable()->after('shipment_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['courier', 'tracking_number', 'shipment_status', 'shipped_at']);
        });
    }
};
