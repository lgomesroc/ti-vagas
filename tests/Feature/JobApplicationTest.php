<?php

namespace Tests\Feature;

use App\Models\JobApplication;
use App\Models\User;
use App\Models\Vacancy;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\Concerns\FakesGitHub;
use Tests\TestCase;

class JobApplicationTest extends TestCase
{
    use FakesGitHub, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpGitHub();
    }

    public function test_register_login_and_logout(): void
    {
        $this->post(route('register'), ['name' => 'Maria', 'email' => 'Maria@Example.com', 'password' => 'segredo123', 'password_confirmation' => 'segredo123'])
            ->assertRedirect(route('applications.index'));
        $this->assertDatabaseHas('users', ['email' => 'maria@example.com']);

        $this->post(route('logout'));
        $this->assertGuest();

        $this->post(route('login'), ['email' => 'maria@example.com', 'password' => 'errada'])->assertSessionHasErrors('email');
        $this->post(route('login'), ['email' => 'MARIA@example.com', 'password' => 'segredo123']);
        $this->assertAuthenticated();
    }

    public function test_login_attempts_are_limited(): void
    {
        foreach (range(1, 6) as $attempt) {
            $this->post(route('login'), ['email' => 'x@example.com', 'password' => 'errada']);
        }

        $this->post(route('login'), ['email' => 'x@example.com', 'password' => 'errada'])->assertStatus(429);
    }

    public function test_password_reset(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'maria@example.com']);
        $this->post(route('password.email'), ['email' => $user->email])->assertSessionHas('status');

        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use ($user): bool {
            $this->post(route('password.update'), ['token' => $notification->token, 'email' => $user->email, 'password' => 'novasenha123', 'password_confirmation' => 'novasenha123'])
                ->assertRedirect(route('login'));

            return true;
        });
        $this->post(route('login'), ['email' => $user->email, 'password' => 'novasenha123']);
        $this->assertAuthenticated();
    }

    public function test_reset_link_ignores_forged_host_and_private_pages_have_no_trackers(): void
    {
        config(['app.google_analytics_id' => 'G-TESTE']);
        Notification::fake();
        $user = User::factory()->create(['email' => 'maria@example.com']);

        $this->withHeaders(['X-Forwarded-Host' => 'evil.example'])->post(route('password.email'), ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use ($user): bool {
            $url = $notification->toMail($user)->actionUrl;
            $this->assertStringStartsWith('https://tivagas.test/redefinir-senha/', $url);

            return true;
        });
        $this->flushHeaders()->get(route('login'))->assertOk()->assertDontSee('googletagmanager')->assertDontSee('adsbygoogle');
    }

    public function test_a_vacancy_the_visitor_cannot_open_cannot_be_added(): void
    {
        $vacancy = Vacancy::create(['title' => 'Antiga', 'company' => 'Acme', 'description' => 'x', 'source' => 'gupy', 'source_url' => 'https://acme.example/2', 'external_id' => '2', 'original_published_at' => now()->subYear(), 'collected_at' => now()->subYear()]);
        $this->actingAs(User::factory()->create());
        $this->get(route('vacancies.show', $vacancy))->assertNotFound();

        $this->post(route('applications.from-vacancy', $vacancy))->assertNotFound();
        $this->assertDatabaseCount('job_applications', 0);
    }

    public function test_guests_cannot_see_applications(): void
    {
        $this->get(route('applications.index'))->assertRedirect(route('login'));
    }

    public function test_adding_a_vacancy_twice_registers_it_once_and_survives_its_removal(): void
    {
        $vacancy = Vacancy::create(['title' => 'Desenvolvedor Júnior', 'location' => 'Brasil', 'work_model' => 'Remoto', 'company' => 'Acme', 'description' => 'x', 'source' => 'gupy', 'source_url' => 'https://acme.example/1', 'external_id' => '1', 'original_published_at' => now(), 'collected_at' => now()]);
        $this->actingAs(User::factory()->create());

        $this->post(route('applications.from-vacancy', $vacancy));
        $this->post(route('applications.from-vacancy', $vacancy));

        $application = JobApplication::sole();
        $this->assertSame(['Acme', 'https://acme.example/1', 'gupy'], [$application->company, $application->job_url, $application->source]);

        $vacancy->delete();
        $this->assertSame('Desenvolvedor Júnior', $application->refresh()->title);
        $this->get(route('applications.index'))->assertOk()->assertSee('Desenvolvedor Júnior');
    }

    public function test_applications_are_private_and_validated(): void
    {
        $application = $this->application(User::factory()->create());
        $this->actingAs(User::factory()->create());

        $this->get(route('applications.show', $application))->assertNotFound();
        $this->patch(route('applications.move', $application), ['status' => 'offer'])->assertNotFound();
        $this->delete(route('applications.destroy', $application))->assertNotFound();
        $this->post(route('applications.store'), ['company' => 'A', 'title' => 'B', 'job_url' => 'javascript:alert(1)'])->assertSessionHasErrors('job_url');
    }

    public function test_deleting_the_account_removes_data_and_revokes_github(): void
    {
        $user = User::factory()->create();
        $this->connectGitHub($user);
        $this->application($user);
        $this->actingAs($user);

        $this->delete(route('account.destroy'), ['password' => 'errada'])->assertSessionHasErrors('password');
        $this->delete(route('account.destroy'), ['password' => 'password'])->assertRedirect(route('vacancies.index'));

        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('job_applications', 0);
        $this->assertDatabaseCount('integration_connections', 0);
    }
}
