<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCtaRequest;
use App\Http\Requests\Admin\UpdateCtaRequest;
use App\Models\Cta;
use App\Models\Subholding;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CtaController extends Controller
{
    public function index(): View
    {
        $ctas = Cta::query()->with('subholding')->latest()->paginate(10);

        return view('admin.ctas.index', compact('ctas'));
    }

    public function create(): View
    {
        $subholdings = Subholding::query()->orderBy('sort_order')->get();

        return view('admin.ctas.create', compact('subholdings'));
    }

    public function store(StoreCtaRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        Cta::query()->create($validated);

        return redirect()->route('admin.ctas.index')->with('status', 'CTA berhasil ditambahkan.');
    }

    public function show(Cta $cta): View
    {
        $cta->load('subholding');

        return view('admin.ctas.show', compact('cta'));
    }

    public function edit(Cta $cta): View
    {
        $subholdings = Subholding::query()->orderBy('sort_order')->get();

        return view('admin.ctas.edit', compact('cta', 'subholdings'));
    }

    public function update(UpdateCtaRequest $request, Cta $cta): RedirectResponse
    {
        $validated = $request->validated();
        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $cta->update($validated);

        return redirect()->route('admin.ctas.index')->with('status', 'CTA berhasil diperbarui.');
    }

    public function destroy(Cta $cta): RedirectResponse
    {
        $cta->delete();

        return redirect()->route('admin.ctas.index')->with('status', 'CTA berhasil dihapus.');
    }
}
