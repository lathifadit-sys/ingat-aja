<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['dedupe_key', 'user_id', 'type', 'related_type', 'related_id', 'delivered_at'])]
class ReminderDelivery extends Model
{
    protected function casts(): array
    {
        return [
            'delivered_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
