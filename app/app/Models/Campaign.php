<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'user_id',
    'template_id',
    'mail_provider_config_id',
    'campaign_name',
    'original_filename',
    'subject_template',
    'body_template',
    'total_rows',
    'valid_rows',
    'invalid_rows',
    'required_credits',
    'reserved_credits',
    'sent_count',
    'failed_count',
    'status',
])]
class Campaign extends Model
{
    public const STATUS_DRAFT = 'draft';
    public const STATUS_STAGED = 'staged';
    public const STATUS_QUEUED = 'queued';
    public const STATUS_SENDING = 'sending';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_COMPLETED_WITH_FAILURES = 'completed_with_failures';
    public const STATUS_CANCELLED = 'cancelled';

    public const STATUSES = [
        self::STATUS_DRAFT,
        self::STATUS_STAGED,
        self::STATUS_QUEUED,
        self::STATUS_SENDING,
        self::STATUS_COMPLETED,
        self::STATUS_COMPLETED_WITH_FAILURES,
        self::STATUS_CANCELLED,
    ];

    protected function casts(): array
    {
        return [
            'total_rows' => 'integer',
            'valid_rows' => 'integer',
            'invalid_rows' => 'integer',
            'required_credits' => 'integer',
            'reserved_credits' => 'integer',
            'sent_count' => 'integer',
            'failed_count' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(Template::class);
    }

    public function mailProviderConfig(): BelongsTo
    {
        return $this->belongsTo(MailProviderConfig::class);
    }

    public function campaignRecipients(): HasMany
    {
        return $this->hasMany(CampaignRecipient::class);
    }

    public function campaignUploads(): HasMany
    {
        return $this->hasMany(CampaignUpload::class);
    }
}
