<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Subholding;
use App\Services\SeoService;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class SubholdingProductController extends Controller
{
    public function __construct(private readonly SeoService $seoService)
    {
    }

    public function show(string $locale, Subholding $subholding, Product $product): View
    {
        abort_unless($subholding->is_active, 404);
        abort_unless($product->subholding_id === $subholding->id && $product->is_active, 404);

        $relatedProducts = Product::query()
            ->active()
            ->where('subholding_id', $subholding->id)
            ->whereKeyNot($product->id)
            ->orderBy('sort_order')
            ->limit(4)
            ->get();

        $galleryImages = $this->galleryImages($product);

        $meta = $this->seoService->forDynamic(
            null,
            null,
            $product->name,
            $product->summary,
            $locale
        );

        return view('public.subholdings.products.show', compact(
            'subholding',
            'product',
            'relatedProducts',
            'galleryImages',
            'meta',
            'locale'
        ));
    }

    /**
     * @return Collection<int, string>
     */
    private function galleryImages(Product $product): Collection
    {
        return collect($product->gallery_images ?? [])
            ->prepend($product->image_path)
            ->filter(fn ($image) => filled($image))
            ->values();
    }
}
