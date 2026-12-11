<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['code', 'name', 'chicken_type', 'quantity', 'started_at', 'coop', 'status', 'notes', 'created_by', 'updated_by'])]
class Flock extends Model
{
    use HasFactory, SoftDeletes;

    protected function casts(): array
    {
        return ['started_at' => 'date', 'quantity' => 'integer'];
    }

    protected function age(): Attribute
    {
        return Attribute::get(fn (): int => (int) $this->started_at->copy()->startOfDay()->diffInDays(today()));
    }

    public function feedSchedules(): HasMany
    {
        return $this->hasMany(FeedSchedule::class);
    }

    public function vaccinationSchedules(): HasMany
    {
        return $this->hasMany(VaccinationSchedule::class);
    }
}
