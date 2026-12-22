<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['tontine_group_id', 'user_id', 'body'])]
class TontineMessage extends Model
{
    public function group(): BelongsTo
    {
        return $this->belongsTo(TontineGroup::class, 'tontine_group_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}