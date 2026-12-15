<?php

namespace Tests\Feature;

use App\Models\JobApplication;
use App\Models\Vacancy;
use App\Models\Workspace;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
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

    private function vacancy(array $attributes = []): Vacancy
    {
        return Vacancy::create($attributes + ['title' => 'Desenvolvedor Júnior', 'company' => 'Acme', 'location' => 'Brasil', 'work_model' => 'Remoto', 'description' => 'x', 'source' => 'gupy', 'source_url' => 'https://acme.example/1', 'external_id' => '1', 'original_published_at' => now(), 'collected_at' => now()]);
    }

    public function test_there_is_no_login_or_registration(): void
    {
        foreach (['/entrar', '/cadastro', '/esqueci-senha', '/redefinir-senha/x'] as $path) {
            $this->get($path)->assertNotFound();
        }
        $this->assertFalse(Schema::hasColumn('users', 'workspace_id'));
        $this->assertFalse(Route::has('login'));
    }

    public function test_the_kanban_opens_empty_without_creating_anything(): void
    {
        $this->get(route('applications.index'))->assertOk()->assertSee('Minhas candidaturas');
        $this->get(route('integrations.index'))->assertOk();

        $this->assertDatabaseCount('workspaces', 0);
    }

    public function test_following_a_vacancy_creates_the_workspace_cookie_and_registers_it_once(): void
    {
        $vacancy = $this->vacancy();

        $response = $this->post(route('applications.from-vacancy', $vacancy));
        $cookie = collect($response->headers->getCookies())->first(fn ($c) => $c->getName() === Workspace::COOKIE);
        $this->assertNotNull($cookie);

        $this->withUnencryptedCookie(Workspace::COOKIE, $cookie->getValue());
        $this->post(route('applications.from-vacancy', $vacancy));

        $application = JobApplication::sole();
        $this->assertSame(['Acme', 'https://acme.example/1', 'gupy'], [$application->company, $application->job_url, $application->source]);

        $vacancy->delete();
        $this->assertSame('Desenvolvedor Júnior', $application->refresh()->title);
        $this->get(route('applications.index'))->assertOk()->assertSee('Desenvolvedor Júnior');
    }

    public function test_applications_belong_to_one_browser_only(): void
    {
        $application = $this->application($this->newWorkspace());
        $this->useWorkspace($this->newWorkspace());

        $this->get(route('applications.show', $application))->assertNotFound();
        $this->patch(route('applications.move', $application), ['status' => 'offer'])->assertNotFound();
        $this->delete(route('applications.destroy', $application))->assertNotFound();
        $this->get(route('applications.index'))->assertDontSee('Dev Júnior');
        $this->post(route('applications.store'), ['company' => 'A', 'title' => 'B', 'job_url' => 'javascript:alert(1)'])->assertSessionHasErrors('job_url');
    }

    public function test_a_forged_or_unknown_cookie_gives_no_access(): void
    {
        $application = $this->application($this->newWorkspace());

        $this->withUnencryptedCookie(Workspace::COOKIE, str_repeat('a', 48));
        $this->get(route('applications.show', $application))->assertNotFound();
        $this->withUnencryptedCookie(Workspace::COOKIE, 'curto');
        $this->get(route('applications.show', $application))->assertNotFound();
    }

    public function test_a_vacancy_the_visitor_cannot_open_cannot_be_added(): void
    {
        $vacancy = $this->vacancy(['title' => 'Antiga', 'external_id' => '2', 'source_url' => 'https://acme.example/2', 'original_published_at' => now()->subYear(), 'collected_at' => now()->subYear()]);
        $this->get(route('vacancies.show', $vacancy))->assertNotFound();

        $this->post(route('applications.from-vacancy', $vacancy))->assertNotFound();
        $this->assertDatabaseCount('job_applications', 0);
    }

    public function test_private_pages_have_no_trackers(): void
    {
        config(['app.google_analytics_id' => 'G-TESTE']);

        $this->get(route('applications.index'))->assertOk()->assertDontSee('googletagmanager')->assertDontSee('adsbygoogle');
    }

    public function test_erasing_data_removes_everything_and_revokes_github(): void
    {
        $workspace = $this->newWorkspace();
        $this->connectGitHub($workspace);
        $this->application($workspace);
        $this->useWorkspace($workspace);

        $this->delete(route('integrations.erase'))->assertRedirect(route('vacancies.index'));

        $this->assertDatabaseCount('workspaces', 0);
        $this->assertDatabaseCount('job_applications', 0);
        $this->assertDatabaseCount('integration_connections', 0);
        Http::assertSent(fn ($request) => $request->method() === 'DELETE' && str_contains($request->url(), '/applications/'));
    }

    public function test_send_all_takes_only_pending_applications_to_the_chosen_board_once(): void
    {
        $workspace = $this->newWorkspace();
        $this->useWorkspace($workspace);
        $board = $this->board($this->connectGitHub($workspace));
        $first = $this->application($workspace);
        $this->application($workspace, ['title' => 'Analista']);
        $this->post(route('applications.export', $first), ['board_id' => $board->id]);
        $this->graphql = [];

        $this->post(route('applications.export-all'), ['board_id' => $board->id])->assertSessionHas('status', fn ($m) => str_starts_with($m, '1 candidatura'));
        $this->post(route('applications.export-all'), ['board_id' => $board->id])->assertSessionHas('status', 'Não há candidaturas pendentes de envio.');

        $this->assertCount(1, $this->operations('createDraft'));
        $this->assertDatabaseCount('integration_items', 2);
    }

    public function test_send_all_rejects_another_browsers_board(): void
    {
        $board = $this->board($this->connectGitHub($this->newWorkspace()));
        $mine = $this->newWorkspace();
        $this->application($mine);
        $this->useWorkspace($mine);

        $this->post(route('applications.export-all'), ['board_id' => $board->id])->assertNotFound();
        $this->assertSame([], $this->graphql);
    }
}
