<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_method_qr_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_method_id')
                ->unique()
                ->constrained()
                ->restrictOnDelete();
            $table->string('mime_type', 100);
            $table->binary('file_data');
            $table->timestamps();
        });

        Schema::create('order_payment_proofs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')
                ->unique()
                ->constrained()
                ->restrictOnDelete();
            $table->string('mime_type', 100);
            $table->binary('file_data');
            $table->timestamps();
        });

        if (DB::connection()->getDriverName() === 'mysql') {
            // MySQL's default BLOB is too small for the validated 5 MB uploads.
            DB::statement('ALTER TABLE payment_method_qr_images MODIFY file_data MEDIUMBLOB NOT NULL');
            DB::statement('ALTER TABLE order_payment_proofs MODIFY file_data MEDIUMBLOB NOT NULL');
        }
    }

    public function down(): void
    {
        throw new LogicException('Rolling back would permanently delete user-uploaded image data.');
    }
};
