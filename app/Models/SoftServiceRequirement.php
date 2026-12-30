<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SoftServiceRequirement extends Model
{
    protected $fillable = [
        'soft_service_id',
        'label',
        'field_type',
        'is_required',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_required' => 'boolean',
        ];
    }

    public function softService(): BelongsTo
    {
        return $this->belongsTo(SoftService::class);
    }
}
