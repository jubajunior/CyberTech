<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'number', 'customer_name', 'customer_email', 'customer_phone',
        'shipping_address', 'payment_method', 'payment_status', 'paid_at', 'status', 'subtotal', 'shipping', 'total',
        'courier', 'tracking_number', 'shipment_status', 'shipped_at', 'coupon_code', 'discount',
        'division', 'district', 'area_name', 'house_street',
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
        ];
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function paymentMethodLabel(): string
    {
        return match ($this->payment_method) {
            'cod' => __('Cash on delivery'),
            'bangla_qr' => __('Bangla QR'),
            'bank' => __('Bank'),
            'bkash' => __('bKash'),
            'nagad' => __('Nagad'),
            default => ucwords(str_replace('_', ' ', $this->payment_method)),
        };
    }
}
