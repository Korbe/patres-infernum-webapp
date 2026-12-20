<?php

namespace App\Models;

use App\Enums\EventType;
use Database\Factories\EventFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $title
 * @property EventType $type
 * @property Carbon $starts_on
 * @property Carbon|null $ends_on
 * @property string|null $starts_at
 * @property string|null $location
 * @property string|null $description
 * @property bool $is_own
 */
#[Fillable(['title', 'type', 'starts_on', 'ends_on', 'starts_at', 'location', 'description', 'is_own'])]
class Event extends Model
{
    /** @use HasFactory<EventFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => EventType::class,
            'starts_on' => 'date:Y-m-d',
            'ends_on' => 'date:Y-m-d',
            'is_own' => 'boolean',
        ];
    }

    /**
     * Termine, die heute noch laufen oder in der Zukunft liegen.
     *
     * @param  Builder<Event>  $query
     */
    public function scopeUpcoming(Builder $query): void
    {
        $query->where(fn (Builder $q) => $q
            ->whereDate('starts_on', '>=', today())
            ->orWhereDate('ends_on', '>=', today()));
    }

    /**
     * @param  Builder<Event>  $query
     */
    public function scopePast(Builder $query): void
    {
        $query->whereDate('starts_on', '<', today())
            ->where(fn (Builder $q) => $q
                ->whereNull('ends_on')
                ->orWhereDate('ends_on', '<', today()));
    }
}
