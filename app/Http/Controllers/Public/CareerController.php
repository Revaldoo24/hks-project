<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\StoreApplicantRequest;
use App\Models\Applicant;
use App\Models\Job;
use App\Services\FileUploadService;
use App\Services\SeoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CareerController extends Controller
{
    public function __construct(
        private readonly FileUploadService $fileUploadService,
        private readonly SeoService $seoService
    ) {
    }

    public function index(string $locale): View
    {
        $jobs = Job::query()
            ->published()
            ->latest('published_at')
            ->paginate(9);

        $meta = $this->seoService->forStaticPage('careers', $locale);

        return view('public.careers.index', compact('jobs', 'meta', 'locale'));
    }

    public function show(string $locale, Job $job): View
    {
        abort_unless($job->published_at === null || $job->published_at->isPast(), 404);

        $meta = $this->seoService->forDynamic(
            $job->meta_title,
            $job->meta_description,
            $job->title,
            null,
            $locale
        );

        return view('public.careers.show', compact('job', 'meta', 'locale'));
    }

    public function apply(StoreApplicantRequest $request, string $locale, Job $job): RedirectResponse
    {
        $isOpen = $job->status === 'open' && ($job->closes_at === null || $job->closes_at->isFuture());

        if (! $isOpen) {
            return back()->withErrors(['job' => __('site.job_closed')]);
        }

        $validated = $request->validated();

        $cvPath = $this->fileUploadService->storePrivateCv($request->file('cv'));

        Applicant::query()->create([
            'job_id' => $job->id,
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'domicile' => $validated['domicile'] ?? null,
            'cover_letter' => $validated['cover_letter'] ?? null,
            'cv_path' => $cvPath,
            'locale' => $locale,
            'applied_at' => now(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return back()->with('success', __('site.application_submitted'));
    }
}
