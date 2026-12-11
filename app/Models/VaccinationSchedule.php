<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['flock_id', 'vaccine_name', 'scheduled_date', 'method', 'notes', 'status', 'next_date', 'completed_at', 'completed_by', 'created_by', 'updated_by'])]
class VaccinationSchedule extends Model
{
    protected function casts(): array
    {
        return ['scheduled_date' => 'date', 'next_date' => 'date', 'completed_at' => 'datetime'];
    }

    public function flock(): BelongsTo
    {
        return $this->belongsTo(Flock::class)->withTrashed();
    }
}
