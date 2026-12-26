<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class HomeHeroAction extends Model
{
    use HasTranslations;

    protected $fillable = [
        'translations',
        'label',
        'href',
        'style',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'translations' => 'array',
        ];
    }
}
