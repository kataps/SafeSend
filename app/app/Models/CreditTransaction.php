<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'user_id',
    'type',
    'amount',
    'amount_before',
    'amount_after',
    'reason',
    'reference_type',
    'reference_id',
])]
class CreditTransaction extends Model
{
    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'amount_before' => 'integer',
            'amount_after' => 'integer',
            'reference_id' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
