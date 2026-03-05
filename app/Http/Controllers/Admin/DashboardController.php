<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Applicant;
use App\Models\Article;
use App\Models\Job;
use App\Models\Subholding;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'articles' => Article::query()->count(),
            'applicants' => Applicant::query()->count(),
            'subholdings' => Subholding::query()->count(),
            'jobs' => Job::query()->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
