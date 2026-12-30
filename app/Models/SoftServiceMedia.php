<?php

namespace App\Models;

use App\Models\Concerns\HasRemoteMediaUrl;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SoftServiceMedia extends Model
{
    use HasRemoteMediaUrl;

    protected $fillable = [
        'soft_service_id',
        'file_path',
        'media_url',
        'media_type',
        'sort_order',
    ];

    public function imageUrl(): ?string
    {
        if ($this->file_path !== null) {
            return url('storage/'.$this->file_path);
        }

        return $this->isGooglePhotosImage() ? $this->media_url : null;
    }

    public function softService(): BelongsTo
    {
        return $this->belongsTo(SoftService::class);
    }
}
