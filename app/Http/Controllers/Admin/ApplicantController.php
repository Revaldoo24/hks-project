<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Applicant;
use App\Models\Job;
use App\Services\ApplicantExportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ApplicantController extends Controller
{
    public function __construct(private readonly ApplicantExportService $applicantExportService)
    {
    }

    public function index(Request $request): View
    {
        $query = Applicant::query()->with('job')->latest('applied_at');

        if ($request->filled('job_id')) {
            $query->where('job_id', $request->integer('job_id'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('applied_at', '>=', $request->string('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('applied_at', '<=', $request->string('date_to'));
        }

        $applicants = $query->paginate(15)->withQueryString();
        $jobs = Job::query()->orderBy('created_at', 'desc')->get();

        return view('admin.applicants.index', compact('applicants', 'jobs'));
    }

    public function show(Applicant $applicant): View
    {
        $applicant->load('job');

        return view('admin.applicants.show', compact('applicant'));
    }

    public function export(Request $request): BinaryFileResponse
    {
        return $this->applicantExportService->export(
            $request->filled('job_id') ? $request->integer('job_id') : null,
            $request->input('date_from') ?: null,
            $request->input('date_to') ?: null
        );
    }

    public function downloadCv(Applicant $applicant): BinaryFileResponse
    {
        abort_unless(auth()->check(), 403);

        return Storage::disk('private')->download($applicant->cv_path);
    }
}
