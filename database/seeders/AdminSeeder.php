<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Startpasswort nur für die Entwicklung, vor dem Livegang im Profil ändern.
     * firstOrCreate überschreibt ein bereits geändertes Passwort nicht.
     */
    public function run(): void
    {
        User::query()->firstOrCreate(
            ['email' => 'info@korbitsch.at'],
            ['name' => 'Lukas Korbitsch', 'password' => 'password'],
        );
    }
}
