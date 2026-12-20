<?php

namespace Tests\Feature;

use App\Models\HostedRun;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

class ThrottleMessageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->freezeTime();
    }

    /**
     * @param  array<string, string>  $data
     * @return TestResponse<Response>
     */
    private function submit(int $times, string $method, string $url, string $from, array $data = []): TestResponse
    {
        do {
            $this->from($from)->withHeader('X-Inertia', 'true');
            $response = $method === 'PUT' ? $this->put($url, $data) : $this->post($url, $data);
        } while (--$times > 0);

        return $response;
    }

    public function test_the_registration_form_explains_the_limit(): void
    {
        $run = HostedRun::factory()->create();
        $page = route('registration.show', $run);

        $this->submit(20, 'POST', route('registration.store', $run), $page)->assertSessionHasErrors('club_name');
        $this->submit(1, 'POST', route('registration.store', $run), $page)
            ->assertStatus(303)
            ->assertRedirect($page)
            ->assertSessionHasErrors(['run' => 'Zu viele Versuche. In 60 Minuten geht es wieder.'])
            ->assertSessionDoesntHaveErrors('club_name');
    }

    public function test_the_login_explains_the_limit(): void
    {
        $data = ['email' => 'niemand@example.com', 'password' => 'falsch'];

        $this->submit(5, 'POST', route('login.store'), route('login'), $data)
            ->assertSessionHasErrors(['email' => 'Diese Zugangsdaten stimmen nicht.']);
        $this->submit(1, 'POST', route('login.store'), route('login'), $data)
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email' => 'Zu viele Versuche. In einer Minute geht es wieder.']);
    }

    public function test_password_forms_explain_the_limit(): void
    {
        $this->actingAs(User::factory()->create());

        $this->submit(7, 'PUT', route('user-password.update'), route('security.edit'))
            ->assertStatus(303)
            ->assertSessionHasErrors(['current_password' => 'Zu viele Versuche. In einer Minute geht es wieder.']);
    }

    public function test_confirming_the_password_explains_the_limit(): void
    {
        $this->actingAs(User::factory()->create());

        $this->submit(7, 'POST', route('password.confirm.store'), route('password.confirm'), ['password' => 'falsch'])
            ->assertSessionHasErrors(['password' => 'Zu viele Versuche. In einer Minute geht es wieder.']);
    }
}
