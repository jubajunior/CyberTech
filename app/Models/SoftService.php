<?php

namespace App\Models;

use Database\Factories\SoftServiceFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SoftService extends Model
{
    /** @use HasFactory<SoftServiceFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'price',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }
}
