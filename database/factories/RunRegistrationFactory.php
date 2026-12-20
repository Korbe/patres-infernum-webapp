<?php

namespace Database\Factories;

use App\Enums\Arrival;
use App\Enums\CounterInvitation;
use App\Enums\RegistrationStatus;
use App\Models\HostedRun;
use App\Models\RunRegistration;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RunRegistration>
 */
class RunRegistrationFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'hosted_run_id' => HostedRun::factory(),
            'status' => RegistrationStatus::New,
            'club_name' => 'Testpass',
            'chair_name' => fake()->name(),
            'address' => 'Teststraße 1, 9500 Villach',
            'phone' => '0660 1234567',
            'email' => fake()->safeEmail(),
            'zvr' => '123456789',
            'participants_count' => 20,
            'runners_count' => 15,
            'arrival' => Arrival::Bus,
            'founded_year' => 2010,
            'mask_carver' => 'Testschnitzer',
            'fur_supplier' => 'Testfell',
            'members_count' => 30,
            'history' => 'Gegründet von Freunden.',
            'counter_invitation' => CounterInvitation::No,
            'participant_list_path' => 'registrations/1/liste.pdf',
            'participant_list_name' => 'liste.pdf',
            'signature_path' => 'registrations/1/unterschrift.png',
            'signature_name' => 'Max Muster',
            'terms_snapshot' => 'Kein Alkohol',
            'terms_accepted_at' => now(),
        ];
    }
}
