<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('phone', 30)->nullable()->after('email');
            $table->string('division', 100)->nullable()->after('phone');
            $table->string('district', 100)->nullable()->after('division');
            $table->string('area_name', 100)->nullable()->after('district');
            $table->string('house_street')->nullable()->after('area_name');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn(['phone', 'division', 'district', 'area_name', 'house_street']);
        });
    }
};
