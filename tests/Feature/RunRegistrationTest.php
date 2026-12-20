<?php

namespace Tests\Feature;

use App\Enums\RegistrationStatus;
use App\Mail\RegistrationConfirmation;
use App\Mail\RegistrationDecision;
use App\Mail\RegistrationReceived;
use App\Models\HostedRun;
use App\Models\RunRegistration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\TestCase;

class RunRegistrationTest extends TestCase
{
    use RefreshDatabase;

    private const PIXEL = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==';

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake(RunRegistration::DISK);
        Mail::fake();
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function payload(array $overrides = []): array
    {
        return [
            'club_name' => 'Testpass',
            'chair_name' => 'Max Muster',
            'address' => 'Teststraße 1, 9500 Villach',
            'phone' => '+43 660 1234567',
            'email' => 'pass@example.com',
            'zvr' => '123456789',
            'participants_count' => 25,
            'runners_count' => 20,
            'arrival' => '9-sitzer',
            'founded_year' => 2012,
            'mask_carver' => 'Schnitzer',
            'fur_supplier' => 'Fell',
            'members_count' => 40,
            'history' => 'Kurz und gut.',
            'counter_invitation' => 'kein-lauf',
            'participant_list' => UploadedFile::fake()->create('liste.pdf', 100, 'application/pdf'),
            'signature_name' => 'Max Muster',
            'signature' => 'data:image/png;base64,'.self::PIXEL,
            'terms_accepted' => '1',
            'website' => '',
            ...$overrides,
        ];
    }

    public function test_a_club_can_register(): void
    {
        $run = HostedRun::factory()->create();

        $this->post(route('registration.store', $run), $this->payload())
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('registration.thanks', $run));

        $registration = RunRegistration::query()->sole();
        $this->assertSame(RegistrationStatus::New, $registration->status);
        $this->assertSame($run->terms, $registration->terms_snapshot);
        $this->assertSame('liste.pdf', $registration->participant_list_name);
        Storage::disk(RunRegistration::DISK)->assertExists([$registration->participant_list_path, $registration->signature_path]);

        Mail::assertSent(RegistrationReceived::class, config('club.notification_email'));
        Mail::assertSent(RegistrationConfirmation::class, 'pass@example.com');
    }

    /**
     * @return array<string, array{array<string, mixed>, string}>
     */
    public static function invalidInput(): array
    {
        return [
            'mehr Läufer als Teilnehmer' => [['runners_count' => 26], 'runners_count'],
            'unbekannte Anreise' => [['arrival' => 'besen'], 'arrival'],
            'ohne Unterschrift' => [['signature' => ''], 'signature'],
            'gefälschte Unterschrift' => [['signature' => 'data:image/png;base64,'.base64_encode('<script>')], 'signature'],
            'ohne Zustimmung' => [['terms_accepted' => '0'], 'terms_accepted'],
            'ohne Teilnehmerliste' => [['participant_list' => null], 'participant_list'],
            'Honeypot ausgefüllt' => [['website' => 'https://spam.example'], 'website'],
        ];
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    #[DataProvider('invalidInput')]
    public function test_invalid_input_is_rejected(array $overrides, string $field): void
    {
        $run = HostedRun::factory()->create();

        $this->post(route('registration.store', $run), $this->payload($overrides))->assertSessionHasErrors($field);

        $this->assertDatabaseEmpty('run_registrations');
        Mail::assertNothingSent();
    }

    public function test_executable_uploads_are_rejected(): void
    {
        $run = HostedRun::factory()->create();

        $this->post(route('registration.store', $run), $this->payload([
            'participant_list' => UploadedFile::fake()->createWithContent('liste.php', '<?php echo 1;'),
        ]))->assertSessionHasErrors('participant_list');

        $this->post(route('registration.store', $run), $this->payload([
            'participant_list' => UploadedFile::fake()->createWithContent('liste.pdf', '<?php echo 1;')->mimeType('text/x-php'),
        ]))->assertSessionHasErrors('participant_list');
    }

    public function test_registration_is_open_until_the_end_of_the_deadline_day(): void
    {
        $run = HostedRun::factory()->create(['registration_deadline' => '2027-06-30', 'takes_place_at' => '2027-12-11 18:00']);

        $this->travelTo('2027-06-30 23:00');
        $this->post(route('registration.store', $run), $this->payload())->assertSessionHasNoErrors();

        $this->travelTo('2027-07-01 00:01');
        $this->post(route('registration.store', $run), $this->payload())->assertSessionHasErrors('run');

        $this->assertDatabaseCount('run_registrations', 1);
    }

    public function test_a_broken_mail_server_does_not_lose_the_registration(): void
    {
        $run = HostedRun::factory()->create();
        Mail::shouldReceive('to')->andThrow(new RuntimeException('SMTP down'));

        $this->post(route('registration.store', $run), $this->payload())->assertRedirect(route('registration.thanks', $run));

        $this->assertDatabaseCount('run_registrations', 1);
    }

    public function test_guests_cannot_reach_registration_data(): void
    {
        $registration = RunRegistration::factory()->create();

        foreach (['show', 'participant-list', 'signature'] as $route) {
            $this->get(route("admin.registrations.{$route}", $registration))->assertRedirect(route('login'));
        }

        $this->delete(route('admin.registrations.destroy', $registration))->assertRedirect(route('login'));
        $this->assertModelExists($registration);
    }

    public function test_admin_can_accept_and_the_club_is_notified(): void
    {
        $registration = RunRegistration::factory()->create();

        $this->actingAs(User::factory()->create())
            ->post(route('admin.registrations.decide', $registration), ['status' => 'zugesagt', 'note' => 'Bis bald'])
            ->assertRedirect(route('admin.registrations.show', $registration));

        $this->assertSame(RegistrationStatus::Accepted, $registration->refresh()->status);
        Mail::assertSent(RegistrationDecision::class, fn (RegistrationDecision $mail) => $mail->hasTo($registration->email)
            && $mail->hasSubject('Zusage: Höllennacht'));
    }

    public function test_status_stays_unchanged_when_the_decision_mail_fails(): void
    {
        $registration = RunRegistration::factory()->create();
        Mail::shouldReceive('to')->andThrow(new RuntimeException('SMTP down'));

        $this->actingAs(User::factory()->create())
            ->post(route('admin.registrations.decide', $registration), ['status' => 'abgesagt']);

        $this->assertSame(RegistrationStatus::New, $registration->refresh()->status);
    }

    public function test_mails_render(): void
    {
        $registration = RunRegistration::factory()->create(['club_name' => '<b>Pass</b>']);

        (new RegistrationReceived($registration))->assertDontSeeInHtml('<b>Pass</b>', false);
        (new RegistrationConfirmation($registration))->assertSeeInHtml('keine fixe Zusage');
        (new RegistrationDecision($registration, RegistrationStatus::Accepted, 'Bis bald'))->assertSeeInHtml('Bis bald')->assertSeeInHtml('Ihr seid dabei');
        (new RegistrationDecision($registration, RegistrationStatus::Declined))->assertSeeInHtml('Leider kein Startplatz');
    }

    public function test_mails_use_the_club_design_and_do_not_turn_input_into_links(): void
    {
        $registration = RunRegistration::factory()->create([
            'club_name' => '[Gratis](https://boese.example)',
            'chair_name' => '[Klick](https://boese.example) | <b>x</b>',
        ]);

        (new RegistrationReceived($registration))
            ->assertSeeInHtml('images/mail-logo.jpg')
            ->assertSeeInHtml('[Gratis](https://boese.example)')
            ->assertSeeInHtml('[Klick](https://boese.example) | <b>x</b>')
            ->assertDontSeeInHtml('href="https://boese.example"', false)
            ->assertSeeInText($registration->phone);
    }

    public function test_participant_lists_can_be_deleted_for_a_whole_run(): void
    {
        $registration = RunRegistration::factory()->create();
        $disk = Storage::disk(RunRegistration::DISK);
        $disk->put('registrations/1/liste.pdf', 'x');
        $disk->put('registrations/1/unterschrift.png', 'x');
        $this->actingAs(User::factory()->create());

        $this->delete(route('admin.runs.participant-lists.destroy', $registration->hostedRun));

        $disk->assertMissing('registrations/1/liste.pdf');
        $disk->assertExists('registrations/1/unterschrift.png');
        $this->assertNull($registration->refresh()->participant_list_path);

        $this->delete(route('admin.registrations.destroy', $registration));
        $disk->assertMissing('registrations/1/unterschrift.png');
        $this->assertModelMissing($registration);
    }

    public function test_a_run_with_registrations_cannot_be_deleted(): void
    {
        $registration = RunRegistration::factory()->create();

        $this->actingAs(User::factory()->create())
            ->delete(route('admin.runs.destroy', $registration->hostedRun))
            ->assertSessionHasErrors('run');

        $this->assertModelExists($registration->hostedRun);
    }
}
