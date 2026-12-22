<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'tontine_group_id',
    'user_id',
    'person_id',
    'member_name',
    'role',
    'payout_order',
    'payout_status',
    'payout_date',
])]
class TontineMember extends Model
{
    protected function casts(): array
    {
        return [
            'payout_date' => 'date',
        ];
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(TontineGroup::class, 'tontine_group_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class);
    }

    public function contributions(): HasMany
    {
        return $this->hasMany(TontineContribution::class);
    }
}