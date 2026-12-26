<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class HomeHero extends Model
{
    use HasTranslations;

    protected $fillable = [
        'translations',
        'eyebrow',
        'heading',
        'highlighted_heading',
        'description',
        'image_url',
        'image_alt',
        'offer_label',
        'offer_text',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'translations' => 'array',
        ];
    }

    public static function current(): self
    {
        return static::query()->firstOrCreate(['id' => 1]);
    }
}
