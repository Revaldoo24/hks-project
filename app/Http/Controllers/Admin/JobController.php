<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreJobRequest;
use App\Http\Requests\Admin\UpdateJobRequest;
use App\Models\Job;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class JobController extends Controller
{
    public function index(): View
    {
        $jobs = Job::query()->latest()->paginate(10);

        return view('admin.jobs.index', compact('jobs'));
    }

    public function create(): View
    {
        return view('admin.jobs.create');
    }

    public function store(StoreJobRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        if ($validated['status'] === 'open' && empty($validated['published_at'])) {
            $validated['published_at'] = now();
        }

        Job::query()->create($validated);

        return redirect()->route('admin.jobs.index')->with('status', 'Lowongan berhasil ditambahkan.');
    }

    public function show(Job $job): View
    {
        return view('admin.jobs.show', compact('job'));
    }

    public function edit(Job $job): View
    {
        return view('admin.jobs.edit', compact('job'));
    }

    public function update(UpdateJobRequest $request, Job $job): RedirectResponse
    {
        $validated = $request->validated();

        if ($validated['status'] === 'open' && empty($validated['published_at'])) {
            $validated['published_at'] = now();
        }

        $job->update($validated);

        return redirect()->route('admin.jobs.index')->with('status', 'Lowongan berhasil diperbarui.');
    }

    public function destroy(Job $job): RedirectResponse
    {
        $job->delete();

        return redirect()->route('admin.jobs.index')->with('status', 'Lowongan berhasil dihapus.');
    }
}
