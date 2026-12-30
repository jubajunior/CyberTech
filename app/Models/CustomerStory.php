<?php

namespace App\Models;

use Database\Factories\CustomerStoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CustomerStory extends Model
{
    /** @use HasFactory<CustomerStoryFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'customer_name',
        'product_name',
        'product_url',
        'body',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function media(): HasMany
    {
        return $this->hasMany(CustomerStoryMedia::class)->orderBy('sort_order')->orderBy('id');
    }
}
