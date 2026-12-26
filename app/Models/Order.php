<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'number', 'customer_name', 'customer_email', 'customer_phone',
        'shipping_address', 'payment_method', 'payment_status', 'paid_at', 'status', 'subtotal', 'shipping', 'total',
        'courier', 'tracking_number', 'shipment_status', 'shipped_at', 'coupon_code', 'discount',
        'division', 'district', 'area_name', 'house_street',
        'archived_at', 'payment_proof_path',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'shipping' => 'decimal:2',
            'total' => 'decimal:2',
            'paid_at' => 'datetime',
            'shipped_at' => 'datetime',
            'discount' => 'decimal:2',
            'archived_at' => 'datetime',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class)->whereNull('removed_at');
    }

    public function allItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class, 'payment_method', 'code');
    }

    public function paymentProof(): HasOne
    {
        return $this->hasOne(OrderPaymentProof::class);
    }

    public function paymentMethodLabel(): string
    {
        if ($this->paymentMethod !== null) {
            return $this->paymentMethod->localizedName();
        }

        return match ($this->payment_method) {
            'cod' => __('Cash on delivery'),
            'bangla_qr' => __('Bangla QR / Bank'),
            'bank' => __('Bank'),
            'bkash' => __('bKash'),
            'nagad' => __('Nagad'),
            default => ucwords(str_replace('_', ' ', $this->payment_method)),
        };
    }
}
