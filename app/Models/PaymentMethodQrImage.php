<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentMethodQrImage extends Model
{
    protected $fillable = [
        'payment_method_id',
        'mime_type',
        'file_data',
    ];

    protected $hidden = [
        'file_data',
    ];

    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class);
    }
}
