<?php

namespace App\Services;

use App\Exports\ApplicantsExport;
use App\Models\Applicant;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ApplicantExportService
{
    public function export(?int $jobId, ?string $dateFrom, ?string $dateTo): BinaryFileResponse
    {
        $query = Applicant::query()->with('job')->latest('applied_at');

        $this->applyFilters($query, $jobId, $dateFrom, $dateTo);

        $filename = 'applicants-'.now()->format('Ymd-His').'.xlsx';

        return Excel::download(new ApplicantsExport($query->get()), $filename);
    }

    private function applyFilters(Builder $query, ?int $jobId, ?string $dateFrom, ?string $dateTo): void
    {
        if ($jobId) {
            $query->where('job_id', $jobId);
        }

        if ($dateFrom) {
            $query->whereDate('applied_at', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('applied_at', '<=', $dateTo);
        }
    }
}
