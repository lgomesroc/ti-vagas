<?php

namespace App\Http\Controllers;

use App\Enums\ApplicationStatus;
use App\Models\IntegrationBoard;
use App\Models\JobApplication;
use App\Models\Vacancy;
use App\Services\Applications\ApplicationSyncService;
use App\Services\Geo\VisitorLocationResolver;
use App\Services\VacancyListing;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class JobApplicationController extends Controller
{
    public function __construct(private readonly ApplicationSyncService $sync) {}

    public function index(Request $request): View
    {
        $applications = $request->user()->jobApplications()->with('integrationItems')->latest('updated_at')->get();

        return view('applications.index', [
            'columns' => ApplicationStatus::cases(),
            'applications' => $applications->groupBy(fn (JobApplication $application) => $application->status->value),
        ]);
    }

    public function create(): View
    {
        return view('applications.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $application = $request->user()->jobApplications()->create($this->validated($request));

        return redirect()->route('applications.show', $application)->with('status', 'Candidatura registrada.');
    }

    public function storeFromVacancy(Request $request, Vacancy $vacancy, VacancyListing $listing, VisitorLocationResolver $location): RedirectResponse
    {
        // Mesma regra da página da vaga; quem já a acompanha pode voltar a ela.
        abort_unless(
            $request->user()->jobApplications()->where('vacancy_id', $vacancy->id)->exists()
                || collect($listing->eligible($location->scopeFromSession($request->session())))->contains(fn (Vacancy $eligible) => $eligible->is($vacancy)),
            404,
        );

        $application = $request->user()->jobApplications()->firstOrCreate(['vacancy_id' => $vacancy->id], [
            'company' => $vacancy->company,
            'title' => $vacancy->title,
            'job_url' => $vacancy->application_url ?: $vacancy->source_url,
            'source' => $vacancy->source,
            'salary' => $vacancy->salary,
        ]);

        return redirect()->route('applications.show', $application)->with(
            'status',
            $application->wasRecentlyCreated ? 'Vaga adicionada às suas candidaturas.' : 'Esta vaga já estava nas suas candidaturas.',
        );
    }

    public function show(Request $request, JobApplication $application): View
    {
        $this->authorizeOwner($request, $application);

        return view('applications.show', [
            'application' => $application->load('integrationItems.board'),
            'boards' => IntegrationBoard::query()
                ->whereHas('connection', fn ($query) => $query
                    ->where('user_id', $request->user()->id)
                    ->where('needs_reauthorization', false))
                ->orderBy('title')->get(),
        ]);
    }

    public function update(Request $request, JobApplication $application): RedirectResponse
    {
        $this->authorizeOwner($request, $application);
        $application->update($this->validated($request));

        return back()
            ->with('status', 'Candidatura atualizada.')
            ->with('warnings', $application->wasChanged()
                ? $this->sync->propagate($application, status: $application->wasChanged('status'), content: true)
                : []);
    }

    public function move(Request $request, JobApplication $application): RedirectResponse
    {
        $this->authorizeOwner($request, $application);
        $data = $request->validate(['status' => ['required', Rule::enum(ApplicationStatus::class)]]);

        $application->status = ApplicationStatus::from($data['status']);
        $firstApplication = $application->status === ApplicationStatus::Applied && $application->applied_at === null;

        if ($firstApplication) {
            $application->applied_at = now('America/Sao_Paulo')->toDateString();
        }

        if (! $application->isDirty()) {
            return back();
        }

        $application->save();

        return back()
            ->with('status', "Movida para “{$application->status->label()}”.")
            ->with('warnings', $this->sync->propagate($application, status: true, content: $firstApplication));
    }

    public function destroy(Request $request, JobApplication $application): RedirectResponse
    {
        $this->authorizeOwner($request, $application);
        $exported = $application->integrationItems()->whereNotNull('external_item_id')->exists();
        $application->delete();

        return redirect()->route('applications.index')->with(
            'status',
            'Candidatura excluída.'.($exported ? ' Os itens já enviados a quadros externos não foram apagados.' : ''),
        );
    }

    /** Envio explícito para um quadro escolhido pelo usuário. */
    public function export(Request $request, JobApplication $application): RedirectResponse
    {
        $this->authorizeOwner($request, $application);
        $data = $request->validate(['board_id' => ['required', 'integer']]);

        $board = IntegrationBoard::query()
            ->whereKey($data['board_id'])
            ->whereHas('connection', fn ($query) => $query->where('user_id', $request->user()->id))
            ->firstOrFail();

        return back()->with('status', $this->sync->export($application, $board));
    }

    public function resync(Request $request, JobApplication $application): RedirectResponse
    {
        $this->authorizeOwner($request, $application);
        $warnings = $this->sync->propagate($application, status: true, content: true);

        return back()->with($warnings === [] ? ['status' => 'Quadros atualizados.'] : ['warnings' => $warnings]);
    }

    private function authorizeOwner(Request $request, JobApplication $application): void
    {
        abort_unless($application->user_id === $request->user()->id, 404);
    }

    /** @return array<string, mixed> */
    private function validated(Request $request): array
    {
        return $request->validate([
            'company' => ['required', 'string', 'max:200'],
            'title' => ['required', 'string', 'max:200'],
            'job_url' => ['nullable', 'url:http,https', 'max:2000'],
            'source' => ['nullable', 'string', 'max:100'],
            'salary' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:5000'],
            'status' => ['sometimes', Rule::enum(ApplicationStatus::class)],
            'applied_at' => ['nullable', 'date', 'before_or_equal:'.now('America/Sao_Paulo')->toDateString()],
        ]);
    }
}
