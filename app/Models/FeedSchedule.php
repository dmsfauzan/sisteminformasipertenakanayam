<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['flock_id', 'feed_date', 'feed_time', 'feed_type', 'quantity', 'unit', 'notes', 'status', 'completed_at', 'completed_by', 'created_by', 'updated_by'])]
class FeedSchedule extends Model
{
    protected function casts(): array
    {
        return ['feed_date' => 'date', 'completed_at' => 'datetime', 'quantity' => 'decimal:2'];
    }

    public function flock(): BelongsTo
    {
        return $this->belongsTo(Flock::class)->withTrashed();
    }
}
