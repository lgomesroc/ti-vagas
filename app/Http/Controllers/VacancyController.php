<?php

namespace App\Http\Controllers;

use App\Models\Vacancy;
use App\Services\Geo\VisitorLocationResolver;
use App\Services\VacancyListing;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;

class VacancyController extends Controller
{
    public function __construct(
        private readonly VacancyListing $listing,
        private readonly VisitorLocationResolver $visitorLocationResolver
    ) {
    }

    public function index(Request $request): View
    {
        $search = trim($request->query('q', ''));
        $company = trim($request->query('company', ''));

        $perPage = 12;
        $currentPage = Paginator::resolveCurrentPage();
        $firstItem = ($currentPage - 1) * $perPage;
        $eligibleCount = 0;
        $items = [];
        $hasMorePages = false;

        foreach ($this->listing->eligible(
            $this->visitorLocationResolver->scopeFromSession(
                $request->session()
            ),
            $search,
            $company
        ) as $vacancy) {
            if ($eligibleCount < $firstItem) {
                $eligibleCount++;
                continue;
            }

            if (count($items) === $perPage) {
                $hasMorePages = true;
                break;
            }

            $items[] = $vacancy;
            $eligibleCount++;
        }

        $vacancies = new Paginator(
            collect($items),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        $vacancies->hasMorePagesWhen($hasMorePages);

        return view('vacancies.index', [
            'vacancies' => $vacancies,
            'search' => $search,
            'companyFilter' => $company,
            'locationMode' => $request->session()->get('location_mode', 'limited'),
        ]);
    }

    public function show(
        Request $request,
        Vacancy $vacancy
    ): View {
        $eligibleVacancy = null;

        foreach ($this->listing->eligible(
            $this->visitorLocationResolver->scopeFromSession(
                $request->session()
            )
        ) as $candidate) {
            if ($candidate->is($vacancy)) {
                $eligibleVacancy = $candidate;
                break;
            }
        }

        abort_unless($eligibleVacancy, 404);

        return view('vacancies.show', [
            'vacancy' => $eligibleVacancy,
        ]);
    }
}
