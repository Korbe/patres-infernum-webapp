<?php

namespace App\Models;

use App\Enums\Arrival;
use App\Enums\CounterInvitation;
use App\Enums\RegistrationStatus;
use Database\Factories\RunRegistrationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

/**
 * @property int $id
 * @property int $hosted_run_id
 * @property RegistrationStatus $status
 * @property string $club_name
 * @property string $chair_name
 * @property string $address
 * @property string $phone
 * @property string $email
 * @property string $zvr
 * @property int $participants_count
 * @property int $runners_count
 * @property Arrival $arrival
 * @property int $founded_year
 * @property string $mask_carver
 * @property string $fur_supplier
 * @property int $members_count
 * @property string $history
 * @property CounterInvitation $counter_invitation
 * @property string|null $participant_list_path
 * @property string|null $participant_list_name
 * @property string $signature_path
 * @property string $signature_name
 * @property string $terms_snapshot
 * @property Carbon $terms_accepted_at
 * @property Carbon|null $decided_at
 * @property Carbon|null $created_at
 * @property-read HostedRun $hostedRun
 */
#[Fillable([
    'status', 'club_name', 'chair_name', 'address', 'phone', 'email', 'zvr',
    'participants_count', 'runners_count', 'arrival', 'founded_year', 'mask_carver',
    'fur_supplier', 'members_count', 'history', 'counter_invitation',
    'participant_list_path', 'participant_list_name', 'signature_path',
    'signature_name', 'terms_snapshot', 'terms_accepted_at', 'decided_at',
])]
#[Hidden(['participant_list_path', 'signature_path'])]
class RunRegistration extends Model
{
    /** @use HasFactory<RunRegistrationFactory> */
    use HasFactory;

    /** Nicht öffentlicher Speicher: Listen enthalten Geburtsdaten. */
    public const DISK = 'local';

    protected static function booted(): void
    {
        static::deleted(function (RunRegistration $registration): void {
            Storage::disk(self::DISK)->delete(array_filter([
                $registration->participant_list_path,
                $registration->signature_path,
            ]));
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => RegistrationStatus::class,
            'arrival' => Arrival::class,
            'counter_invitation' => CounterInvitation::class,
            'terms_accepted_at' => 'datetime',
            'decided_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<HostedRun, $this>
     */
    public function hostedRun(): BelongsTo
    {
        return $this->belongsTo(HostedRun::class);
    }

    public function deleteParticipantList(): void
    {
        if ($this->participant_list_path) {
            Storage::disk(self::DISK)->delete($this->participant_list_path);
        }

        $this->update(['participant_list_path' => null, 'participant_list_name' => null]);
    }
}
