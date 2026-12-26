<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CollaborationPartner extends Model
{
    public const COLORS = [
        'violet' => ['label' => 'Violet', 'class' => 'bg-violet-700'],
        'indigo' => ['label' => 'Indigo', 'class' => 'bg-indigo-600'],
        'fuchsia' => ['label' => 'Fuchsia', 'class' => 'bg-fuchsia-600'],
        'blue' => ['label' => 'Blue', 'class' => 'bg-blue-600'],
        'amber' => ['label' => 'Amber', 'class' => 'bg-amber-500'],
        'cyan' => ['label' => 'Cyan', 'class' => 'bg-cyan-600'],
        'emerald' => ['label' => 'Emerald', 'class' => 'bg-emerald-600'],
        'rose' => ['label' => 'Rose', 'class' => 'bg-rose-600'],
        'slate' => ['label' => 'Slate', 'class' => 'bg-slate-800'],
        'orange' => ['label' => 'Orange', 'class' => 'bg-orange-600'],
    ];

    protected $fillable = [
        'name',
        'category',
        'mark',
        'logo_url',
        'color',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function getColorClassAttribute(): string
    {
        return self::COLORS[$this->color]['class'] ?? self::COLORS['violet']['class'];
    }
}
