<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'tontine_group_id',
    'tontine_member_id',
    'round_number',
    'due_date',
    'amount_due',
    'amount_paid',
    'interest_or_bid_rate',
    'status',
    'paid_at',
])]
class TontineContribution extends Model
{
    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'amount_due' => 'decimal:2',
            'amount_paid' => 'decimal:2',
            'interest_or_bid_rate' => 'decimal:2',
            'paid_at' => 'date',
        ];
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(TontineGroup::class, 'tontine_group_id');
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(TontineMember::class, 'tontine_member_id');
    }
}