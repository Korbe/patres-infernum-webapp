<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

class CreateAdmin extends Command
{
    protected $signature = 'admin:create';

    protected $description = 'Legt ein weiteres Admin-Konto an';

    public function handle(): int
    {
        $name = text('Name', required: true);
        $email = text('E-Mail', required: true, validate: ['email' => 'required|email|max:255|unique:users,email']);
        $password = password('Passwort (mind. 12 Zeichen)', required: true, validate: ['password' => 'required|min:12']);

        User::query()->create(['name' => $name, 'email' => strtolower($email), 'password' => $password]);

        $this->components->info("Admin {$email} angelegt.");

        return self::SUCCESS;
    }
}
