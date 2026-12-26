<?php

namespace App\Models;

use Database\Factories\PaymentMethodFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PaymentMethod extends Model
{
    /** @use HasFactory<PaymentMethodFactory> */
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'description',
        'payment_number',
        'qr_image_path',
        'requires_proof',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'name' => 'array',
            'description' => 'array',
            'requires_proof' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function localizedName(): string
    {
        $names = $this->name ?? [];

        return $names[app()->getLocale()] ?? $names['en'] ?? $this->code;
    }

    public function localizedDescription(): string
    {
        $descriptions = $this->description ?? [];

        return $descriptions[app()->getLocale()] ?? $descriptions['en'] ?? '';
    }

    public function qrImage(): HasOne
    {
        return $this->hasOne(PaymentMethodQrImage::class);
    }

    public function qrImageUrl(): ?string
    {
        $hasStoredImage = $this->relationLoaded('qrImage')
            ? $this->qrImage !== null
            : $this->qrImage()->exists();

        return ($this->qr_image_path !== null || $hasStoredImage)
            ? route('payment-methods.qr-image', $this)
            : null;
    }
}
