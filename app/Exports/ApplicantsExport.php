<?php

namespace App\Exports;

use App\Models\Applicant;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ApplicantsExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping
{
    public function __construct(private readonly Collection $rows)
    {
    }

    public function collection(): Collection
    {
        return $this->rows;
    }

    public function headings(): array
    {
        return [
            'Applied At',
            'Job',
            'Full Name',
            'Email',
            'Phone',
            'Domicile',
            'Locale',
        ];
    }

    /**
     * @param  Applicant  $applicant
     */
    public function map($applicant): array
    {
        return [
            optional($applicant->applied_at)->format('Y-m-d H:i:s'),
            $applicant->job?->title['id'] ?? '-',
            $applicant->full_name,
            $applicant->email,
            $applicant->phone,
            $applicant->domicile,
            $applicant->locale,
        ];
    }
}
