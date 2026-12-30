<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Database\Factories\SoftServiceFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SoftService extends Model
{
    /** @use HasFactory<SoftServiceFactory> */
    use HasFactory, HasTranslations;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'translations',
        'image_url',
        'banner_image_path',
        'price',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_active' => 'boolean',
            'translations' => 'array',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function bannerImageUrl(): ?string
    {
        if ($this->banner_image_path !== null) {
            return url('storage/'.$this->banner_image_path);
        }

        return $this->image_url;
    }

    public function requirements(): HasMany
    {
        return $this->hasMany(SoftServiceRequirement::class)->orderBy('sort_order')->orderBy('id');
    }

    public function media(): HasMany
    {
        return $this->hasMany(SoftServiceMedia::class)->orderBy('sort_order')->orderBy('id');
    }
}
