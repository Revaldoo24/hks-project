<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSubholdingRequest;
use App\Http\Requests\Admin\UpdateSubholdingRequest;
use App\Models\Subholding;
use App\Services\FileUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SubholdingController extends Controller
{
    public function __construct(private readonly FileUploadService $fileUploadService)
    {
    }

    public function index(): View
    {
        $subholdings = Subholding::query()
            ->withCount('products')
            ->orderBy('sort_order')
            ->paginate(10);

        return view('admin.subholdings.index', compact('subholdings'));
    }

    public function create(): View
    {
        return view('admin.subholdings.create');
    }

    public function store(StoreSubholdingRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        if ($request->hasFile('banner')) {
            $validated['banner_path'] = $this->fileUploadService->storePublicImage($request->file('banner'), 'subholdings');
        }

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        Subholding::query()->create($validated);

        return redirect()->route('admin.subholdings.index')->with('status', 'Subholding berhasil ditambahkan.');
    }

    public function show(Subholding $subholding): View
    {
        $subholding->load('products');

        return view('admin.subholdings.show', compact('subholding'));
    }

    public function edit(Subholding $subholding): View
    {
        return view('admin.subholdings.edit', compact('subholding'));
    }

    public function update(UpdateSubholdingRequest $request, Subholding $subholding): RedirectResponse
    {
        $validated = $request->validated();

        if ($request->hasFile('banner')) {
            $this->fileUploadService->deletePublic($subholding->banner_path);
            $validated['banner_path'] = $this->fileUploadService->storePublicImage($request->file('banner'), 'subholdings');
        }

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $subholding->update($validated);

        return redirect()->route('admin.subholdings.index')->with('status', 'Subholding berhasil diperbarui.');
    }

    public function destroy(Subholding $subholding): RedirectResponse
    {
        $this->fileUploadService->deletePublic($subholding->banner_path);

        foreach ($subholding->products as $product) {
            $this->fileUploadService->deletePublic($product->image_path);
        }

        $subholding->delete();

        return redirect()->route('admin.subholdings.index')->with('status', 'Subholding berhasil dihapus.');
    }
}
