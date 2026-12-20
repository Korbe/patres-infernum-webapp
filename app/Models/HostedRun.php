<?php

namespace App\Models;

use Database\Factories\HostedRunFactory;
use Illuminate\Database\Eloquent\Attributes\Appends;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * Ein Lauf, den Patres Infernum selbst veranstaltet und zu dem sich Vereine anmelden.
 *
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property Carbon $takes_place_at
 * @property string $location
 * @property Carbon $registration_deadline
 * @property bool $registration_enabled
 * @property string $intro
 * @property string $info
 * @property string $terms
 * @property-read bool $is_open
 */
#[Fillable(['title', 'slug', 'takes_place_at', 'location', 'registration_deadline', 'registration_enabled', 'intro', 'info', 'terms'])]
#[Appends(['is_open'])]
class HostedRun extends Model
{
    /** @use HasFactory<HostedRunFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'takes_place_at' => 'datetime',
            'registration_deadline' => 'date:Y-m-d',
            'registration_enabled' => 'boolean',
        ];
    }

    /**
     * @return HasMany<RunRegistration, $this>
     */
    public function registrations(): HasMany
    {
        return $this->hasMany(RunRegistration::class);
    }

    /**
     * Der Anmeldeschluss zählt bis Tagesende.
     */
    public function getIsOpenAttribute(): bool
    {
        return $this->registration_enabled
            && $this->registration_deadline->copy()->endOfDay()->isFuture()
            && $this->takes_place_at->isFuture();
    }

    /**
     * @param  Builder<HostedRun>  $query
     */
    public function scopeOpen(Builder $query): void
    {
        $query->where('registration_enabled', true)
            ->whereDate('registration_deadline', '>=', today())
            ->where('takes_place_at', '>', now());
    }

    /**
     * Der Lauf für /laufanmeldung: zuerst offene, dann kommende, sonst der letzte.
     */
    public static function current(): ?self
    {
        return self::query()->open()->orderBy('takes_place_at')->first()
            ?? self::query()->where('takes_place_at', '>', now())->orderBy('takes_place_at')->first()
            ?? self::query()->orderByDesc('takes_place_at')->first();
    }
}
