<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class HostedRunRequest extends FormRequest
{
    /**
     * @return array<string, array<mixed>>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'takes_place_at' => ['required', 'date'],
            'location' => ['required', 'string', 'max:255'],
            'registration_deadline' => ['required', 'date_format:Y-m-d', 'before_or_equal:takes_place_at'],
            'registration_enabled' => ['boolean'],
            'intro' => ['required', 'string', 'max:10000'],
            'info' => ['required', 'string', 'max:10000'],
            'terms' => ['required', 'string', 'max:20000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => 'Titel',
            'takes_place_at' => 'Datum und Uhrzeit',
            'location' => 'Ort',
            'registration_deadline' => 'Anmeldeschluss',
            'intro' => 'Begrüßung',
            'info' => 'Eckdaten',
            'terms' => 'Teilnahmebedingungen',
        ];
    }
}
