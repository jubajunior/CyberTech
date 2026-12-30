<?php

namespace App\Models;

use App\Models\Concerns\HasRemoteMediaUrl;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerStoryMedia extends Model
{
    use HasRemoteMediaUrl;

    protected $fillable = [
        'customer_story_id',
        'file_path',
        'media_url',
        'media_type',
        'alt_text',
        'sort_order',
    ];

    public function customerStory(): BelongsTo
    {
        return $this->belongsTo(CustomerStory::class);
    }
}
