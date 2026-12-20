<?php

namespace Database\Factories;

use App\Models\HostedRun;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HostedRun>
 */
class HostedRunFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => 'Höllennacht',
            'slug' => fake()->unique()->slug(),
            'takes_place_at' => now()->addMonths(6),
            'location' => 'Ossiach',
            'registration_deadline' => today()->addMonths(3),
            'registration_enabled' => true,
            'intro' => 'Willkommen',
            'info' => "Treffpunkt 13 Uhr\nBesprechung 16.30 Uhr",
            'terms' => "Kein Alkohol\nKein Latex",
        ];
    }
}
