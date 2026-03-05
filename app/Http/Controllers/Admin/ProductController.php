<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Models\Product;
use App\Models\Subholding;
use App\Services\FileUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(private readonly FileUploadService $fileUploadService)
    {
    }

    public function index(Subholding $subholding): View
    {
        $products = $subholding->products()->latest()->paginate(10);

        return view('admin.products.index', compact('subholding', 'products'));
    }

    public function create(Subholding $subholding): View
    {
        return view('admin.products.create', compact('subholding'));
    }

    public function store(StoreProductRequest $request, Subholding $subholding): RedirectResponse
    {
        $validated = $request->validated();
        $validated = $this->transformListFields($validated);
        $validated['subholding_id'] = $subholding->id;

        if ($request->hasFile('image')) {
            $validated['image_path'] = $this->fileUploadService->storePublicImage($request->file('image'), 'products');
        }

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        Product::query()->create($validated);

        return redirect()->route('admin.subholdings.products.index', $subholding)->with('status', 'Produk berhasil ditambahkan.');
    }

    public function edit(Subholding $subholding, Product $product): View
    {
        $this->ensureBelongsToSubholding($subholding, $product);

        return view('admin.products.edit', compact('subholding', 'product'));
    }

    public function update(UpdateProductRequest $request, Subholding $subholding, Product $product): RedirectResponse
    {
        $this->ensureBelongsToSubholding($subholding, $product);

        $validated = $request->validated();
        $validated = $this->transformListFields($validated);
        $validated['subholding_id'] = $subholding->id;

        if ($request->hasFile('image')) {
            $this->fileUploadService->deletePublic($product->image_path);
            $validated['image_path'] = $this->fileUploadService->storePublicImage($request->file('image'), 'products');
        }

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $product->update($validated);

        return redirect()->route('admin.subholdings.products.index', $subholding)->with('status', 'Produk berhasil diperbarui.');
    }

    public function destroy(Subholding $subholding, Product $product): RedirectResponse
    {
        $this->ensureBelongsToSubholding($subholding, $product);

        $this->fileUploadService->deletePublic($product->image_path);
        $product->delete();

        return redirect()->route('admin.subholdings.products.index', $subholding)->with('status', 'Produk berhasil dihapus.');
    }

    private function ensureBelongsToSubholding(Subholding $subholding, Product $product): void
    {
        abort_unless($product->subholding_id === $subholding->id, 404);
    }

    /**
     * @param array<string, mixed> $validated
     * @return array<string, mixed>
     */
    private function transformListFields(array $validated): array
    {
        $listFields = ['feature_highlights', 'technical_specs', 'gallery_images'];

        foreach ($listFields as $field) {
            if (! isset($validated[$field])) {
                continue;
            }

            $validated[$field] = collect(preg_split('/\r\n|\r|\n/', (string) $validated[$field]))
                ->map(fn (string $item): string => trim($item))
                ->filter(fn (string $item): bool => filled($item))
                ->values()
                ->all();
        }

        return $validated;
    }
}
