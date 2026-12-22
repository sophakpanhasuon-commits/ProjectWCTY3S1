<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'title',
    'contribution_amount',
    'currency',
    'frequency',
    'total_rounds',
    'start_date',
    'status',
])]
class TontineGroup extends Model
{
    protected function casts(): array
    {
        return [
            'contribution_amount' => 'decimal:2',
            'start_date' => 'date',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function members(): HasMany
    {
        return $this->hasMany(TontineMember::class);
    }

    public function contributions(): HasMany
    {
        return $this->hasMany(TontineContribution::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(TontineMessage::class);
    }
}