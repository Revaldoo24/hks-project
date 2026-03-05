<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBannerRequest;
use App\Http\Requests\Admin\UpdateBannerRequest;
use App\Models\Banner;
use App\Models\Subholding;
use App\Services\FileUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BannerController extends Controller
{
    public function __construct(private readonly FileUploadService $fileUploadService)
    {
    }

    public function index(): View
    {
        $banners = Banner::query()
            ->with('subholding')
            ->latest()
            ->paginate(10);

        return view('admin.banners.index', compact('banners'));
    }

    public function create(): View
    {
        $subholdings = Subholding::query()->orderBy('sort_order')->get();

        return view('admin.banners.create', compact('subholdings'));
    }

    public function store(StoreBannerRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $validated['image_path'] = $this->fileUploadService->storePublicImage($request->file('image'), 'banners');
        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        Banner::query()->create($validated);

        return redirect()->route('admin.banners.index')->with('status', 'Banner berhasil ditambahkan.');
    }

    public function show(Banner $banner): View
    {
        $banner->load('subholding');

        return view('admin.banners.show', compact('banner'));
    }

    public function edit(Banner $banner): View
    {
        $subholdings = Subholding::query()->orderBy('sort_order')->get();

        return view('admin.banners.edit', compact('banner', 'subholdings'));
    }

    public function update(UpdateBannerRequest $request, Banner $banner): RedirectResponse
    {
        $validated = $request->validated();

        if ($request->hasFile('image')) {
            $this->fileUploadService->deletePublic($banner->image_path);
            $validated['image_path'] = $this->fileUploadService->storePublicImage($request->file('image'), 'banners');
        }

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $banner->update($validated);

        return redirect()->route('admin.banners.index')->with('status', 'Banner berhasil diperbarui.');
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        $this->fileUploadService->deletePublic($banner->image_path);
        $banner->delete();

        return redirect()->route('admin.banners.index')->with('status', 'Banner berhasil dihapus.');
    }
}
