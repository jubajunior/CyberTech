<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('payment_methods')
            ->whereNotNull('qr_image_path')
            ->orderBy('id')
            ->chunkById(100, function ($paymentMethods): void {
                foreach ($paymentMethods as $paymentMethod) {
                    if (DB::table('payment_method_qr_images')
                        ->where('payment_method_id', $paymentMethod->id)
                        ->exists()) {
                        continue;
                    }

                    [$fileData, $mimeType] = $this->readLegacyImage(
                        $paymentMethod->qr_image_path,
                        'public',
                    );

                    DB::table('payment_method_qr_images')->insert([
                        'payment_method_id' => $paymentMethod->id,
                        'mime_type' => $mimeType,
                        'file_data' => $fileData,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            });

        DB::table('orders')
            ->whereNotNull('payment_proof_path')
            ->orderBy('id')
            ->chunkById(100, function ($orders): void {
                foreach ($orders as $order) {
                    if (DB::table('order_payment_proofs')
                        ->where('order_id', $order->id)
                        ->exists()) {
                        continue;
                    }

                    [$fileData, $mimeType] = $this->readLegacyImage(
                        $order->payment_proof_path,
                        'local',
                    );

                    DB::table('order_payment_proofs')->insert([
                        'order_id' => $order->id,
                        'mime_type' => $mimeType,
                        'file_data' => $fileData,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            });
    }

    public function down(): void
    {
        throw new LogicException('Rolling back would permanently delete user-uploaded image data.');
    }

    /**
     * @return array{string, string}
     */
    private function readLegacyImage(string $path, string $diskName): array
    {
        if ($path === '' || str_contains($path, '..') || str_starts_with($path, '/')) {
            throw new RuntimeException('A legacy uploaded image has an unsafe stored path.');
        }

        if ($diskName === 'public' && str_starts_with($path, 'img/')) {
            $imagePath = public_path($path);
            if (! is_file($imagePath)) {
                throw new RuntimeException('A legacy payment QR image is missing from the public directory.');
            }

            $fileData = file_get_contents($imagePath);
            $mimeType = mime_content_type($imagePath);
        } else {
            $disk = Storage::disk($diskName);
            if (! $disk->exists($path)) {
                throw new RuntimeException('A legacy uploaded payment image is missing from storage.');
            }

            $fileData = $disk->get($path);
            $mimeType = $disk->mimeType($path);
        }

        if (! is_string($fileData) || ! is_string($mimeType)
            || ! in_array($mimeType, ['image/jpeg', 'image/png', 'image/webp'], true)) {
            throw new RuntimeException('A legacy payment image is unreadable or has an unsupported format.');
        }

        return [$fileData, $mimeType];
    }
};
