<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'campaign_id',
    'original_filename',
    'stored_path',
    'headers_json',
])]
class CampaignUpload extends Model
{
    protected function casts(): array
    {
        return [
            'headers_json' => 'array',
        ];
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }
}
