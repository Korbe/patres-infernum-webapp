<?php

namespace App\Http\Requests;

use App\Enums\Arrival;
use App\Enums\CounterInvitation;
use App\Models\HostedRun;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class StoreRunRegistrationRequest extends FormRequest
{
    private const SIGNATURE_PREFIX = 'data:image/png;base64,';

    protected function prepareForValidation(): void
    {
        /** @var HostedRun $run */
        $run = $this->route('run');

        if (! $run->is_open) {
            throw ValidationException::withMessages([
                'run' => 'Die Anmeldung für diesen Lauf ist geschlossen.',
            ]);
        }
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'club_name' => ['required', 'string', 'max:255'],
            'chair_name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50', 'regex:/^[0-9+()\/\s.-]{5,}$/'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'zvr' => ['required', 'string', 'max:50'],
            'participants_count' => ['required', 'integer', 'between:1,1000'],
            'runners_count' => ['required', 'integer', 'min:1', 'lte:participants_count'],
            'arrival' => ['required', Rule::enum(Arrival::class)],
            'founded_year' => ['required', 'integer', 'between:1800,'.now()->year],
            'mask_carver' => ['required', 'string', 'max:255'],
            'fur_supplier' => ['required', 'string', 'max:255'],
            'members_count' => ['required', 'integer', 'between:1,5000'],
            'history' => ['required', 'string', 'max:5000'],
            'counter_invitation' => ['required', Rule::enum(CounterInvitation::class)],
            'participant_list' => [
                'required',
                'file',
                'max:10240',
                'extensions:pdf,doc,docx,xls,xlsx,jpg,jpeg,png,webp,heic',
                // Office-Dateien werden je nach Erzeuger als ZIP oder OLE-Container erkannt.
                'mimetypes:application/pdf,application/msword,application/vnd.ms-excel,'
                    .'application/vnd.openxmlformats-officedocument.wordprocessingml.document,'
                    .'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,'
                    .'application/zip,application/CDFV2,application/x-ole-storage,application/vnd.ms-office,'
                    .'image/jpeg,image/png,image/webp,image/heic,image/heif',
            ],
            'signature_name' => ['required', 'string', 'max:255'],
            'signature' => ['required', 'string', 'max:700000', $this->validSignature(...)],
            'terms_accepted' => ['accepted'],
            // Honeypot: für Menschen unsichtbar, Bots füllen es aus.
            'website' => ['prohibited'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'phone.regex' => 'Bitte gib eine gültige Telefonnummer ein.',
            'runners_count.lte' => 'Es können nicht mehr Läufer als Teilnehmer sein.',
            'participant_list.required' => 'Bitte lade eure Teilnehmerliste hoch.',
            'participant_list.extensions' => 'Erlaubt sind Word, Excel, PDF oder ein Foto.',
            'participant_list.mimetypes' => 'Erlaubt sind Word, Excel, PDF oder ein Foto.',
            'participant_list.max' => 'Die Datei darf höchstens 10 MB groß sein.',
            'signature.required' => 'Bitte unterschreibe im Feld.',
            'terms_accepted.accepted' => 'Bitte akzeptiere die Teilnahmebedingungen.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'club_name' => 'Vereinsname',
            'chair_name' => 'Name der Obfrau / des Obmanns',
            'address' => 'Kontaktadresse',
            'phone' => 'Telefonnummer',
            'email' => 'E-Mail',
            'zvr' => 'ZVR-Zahl',
            'participants_count' => 'Anzahl der Teilnehmer',
            'runners_count' => 'Anzahl der Läufer',
            'arrival' => 'Anreise',
            'founded_year' => 'Gründungsjahr',
            'mask_carver' => 'Maskenschnitzer',
            'fur_supplier' => 'Fellausstatter',
            'members_count' => 'Anzahl der Vereinsmitglieder',
            'history' => 'Vereinsgeschichte',
            'counter_invitation' => 'Gegeneinladung',
            'participant_list' => 'Teilnehmerliste',
            'signature_name' => 'Name in Blockschrift',
            'signature' => 'Unterschrift',
        ];
    }

    public function signatureImage(): string
    {
        return (string) self::decodeSignature($this->input('signature'));
    }

    private function validSignature(string $attribute, mixed $value, Closure $fail): void
    {
        $image = self::decodeSignature($value);
        $info = $image ? @getimagesizefromstring($image) : false;

        if ($info === false || $info[2] !== IMAGETYPE_PNG) {
            $fail('Die Unterschrift konnte nicht gelesen werden. Bitte unterschreibe erneut.');
        }
    }

    private static function decodeSignature(mixed $value): ?string
    {
        if (! is_string($value) || ! str_starts_with($value, self::SIGNATURE_PREFIX)) {
            return null;
        }

        return base64_decode(substr($value, strlen(self::SIGNATURE_PREFIX)), true) ?: null;
    }
}
