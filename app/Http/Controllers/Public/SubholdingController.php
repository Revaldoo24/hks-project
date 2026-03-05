<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Banner;
use App\Models\Cta;
use App\Models\Faq;
use App\Models\ServiceCenter;
use App\Models\Subholding;
use App\Services\SeoService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SubholdingController extends Controller
{
    public function __construct(private readonly SeoService $seoService)
    {
    }

    public function show(Request $request, string $locale, Subholding $subholding): View
    {
        abort_unless($subholding->is_active, 404);

        $searchKeyword = trim((string) $request->string('q', ''));
        $selectedCategory = trim((string) $request->string('category', ''));
        $selectedServiceCity = trim((string) $request->string('service_city', ''));
        $selectedShowroomCity = trim((string) $request->string('showroom_city', ''));

        $productsQuery = $subholding->products()->active();

        if (filled($selectedCategory)) {
            $productsQuery->where('category', $selectedCategory);
        }

        if (filled($searchKeyword)) {
            $productsQuery->where(function ($query) use ($searchKeyword): void {
                $query->where('slug', 'like', "%{$searchKeyword}%")
                    ->orWhere('category', 'like', "%{$searchKeyword}%")
                    ->orWhere('name->id', 'like', "%{$searchKeyword}%")
                    ->orWhere('name->en', 'like', "%{$searchKeyword}%")
                    ->orWhere('summary->id', 'like', "%{$searchKeyword}%")
                    ->orWhere('summary->en', 'like', "%{$searchKeyword}%");
            });
        }

        $products = $productsQuery
            ->orderBy('is_featured', 'desc')
            ->orderBy('sort_order')
            ->paginate(8, ['*'], 'products_page')
            ->withQueryString();

        $productOptions = $subholding->products()
            ->active()
            ->orderBy('sort_order')
            ->get(['id', 'name', 'slug']);

        $productCategories = $subholding->products()
            ->active()
            ->whereNotNull('category')
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $articles = Article::query()
            ->published()
            ->where('subholding_id', $subholding->id)
            ->latest('published_at')
            ->paginate(4, ['*'], 'articles_page')
            ->withQueryString();

        $banners = Banner::query()
            ->active()
            ->where('subholding_id', $subholding->id)
            ->where('placement', 'subholding')
            ->orderBy('sort_order')
            ->get();

        $ctas = Cta::query()
            ->active()
            ->where('subholding_id', $subholding->id)
            ->where('page_key', 'subholding')
            ->orderBy('sort_order')
            ->get();

        $serviceCentersQuery = ServiceCenter::query()
            ->active()
            ->where('center_type', 'service_center')
            ->where(function ($query) use ($subholding): void {
                $query->whereNull('subholding_id')
                    ->orWhere('subholding_id', $subholding->id);
            });

        if (filled($selectedServiceCity)) {
            $serviceCentersQuery->where('city', $selectedServiceCity);
        }

        $serviceCenters = $serviceCentersQuery
            ->orderBy('sort_order')
            ->paginate(6, ['*'], 'service_page')
            ->withQueryString();

        $evShowroomsQuery = ServiceCenter::query()
            ->active()
            ->where('center_type', 'ev_showroom')
            ->where(function ($query) use ($subholding): void {
                $query->whereNull('subholding_id')
                    ->orWhere('subholding_id', $subholding->id);
            });

        if (filled($selectedShowroomCity)) {
            $evShowroomsQuery->where('city', $selectedShowroomCity);
        }

        $evShowrooms = $evShowroomsQuery
            ->orderBy('sort_order')
            ->paginate(6, ['*'], 'showroom_page')
            ->withQueryString();

        $serviceCenterCities = ServiceCenter::query()
            ->active()
            ->where('center_type', 'service_center')
            ->where(function ($query) use ($subholding): void {
                $query->whereNull('subholding_id')
                    ->orWhere('subholding_id', $subholding->id);
            })
            ->select('city')
            ->distinct()
            ->orderBy('city')
            ->pluck('city');

        $showroomCities = ServiceCenter::query()
            ->active()
            ->where('center_type', 'ev_showroom')
            ->where(function ($query) use ($subholding): void {
                $query->whereNull('subholding_id')
                    ->orWhere('subholding_id', $subholding->id);
            })
            ->select('city')
            ->distinct()
            ->orderBy('city')
            ->pluck('city');

        $faqs = Faq::query()
            ->active()
            ->where(function ($query) use ($subholding): void {
                $query->whereNull('subholding_id')
                    ->orWhere('subholding_id', $subholding->id);
            })
            ->orderBy('sort_order')
            ->get();

        $relatedSubholdings = Subholding::query()
            ->active()
            ->whereKeyNot($subholding->id)
            ->orderBy('sort_order')
            ->limit(3)
            ->get();

        $meta = $this->seoService->forDynamic(
            $subholding->meta_title,
            $subholding->meta_description,
            $subholding->name,
            $subholding->tagline,
            $locale
        );

        $marketplaceLinks = collect([
            ['label' => 'Shopee', 'url' => $subholding->shopee_url],
            ['label' => 'TikTok', 'url' => $subholding->tiktok_url],
            ['label' => 'Instagram', 'url' => $subholding->instagram_url],
            ['label' => 'WhatsApp', 'url' => $subholding->whatsapp_url],
        ])->filter(fn (array $link) => filled($link['url']))->values();

        $crossCtas = collect([
            [
                'label' => __('site.cta_back_holding'),
                'url' => route('public.home', ['locale' => $locale]),
            ],
        ])->merge(
            $relatedSubholdings->map(fn (Subholding $item): array => [
                'label' => __('site.cta_visit_subholding').': '.($item->name[$locale] ?? $item->name['id'] ?? $item->slug),
                'url' => route('public.subholdings.show', ['locale' => $locale, 'subholding' => $item->slug]),
            ])
        )->values();

        $legalLinks = collect([
            [
                'label' => __('site.privacy_policy'),
                'url' => route('public.legal.privacy', ['locale' => $locale]),
            ],
            [
                'label' => __('site.terms_conditions'),
                'url' => route('public.legal.terms', ['locale' => $locale]),
            ],
            [
                'label' => __('site.sitemap'),
                'url' => route('public.legal.sitemap', ['locale' => $locale]),
            ],
        ]);

        return view('public.subholdings.show', compact(
            'subholding',
            'products',
            'productOptions',
            'productCategories',
            'searchKeyword',
            'selectedCategory',
            'articles',
            'banners',
            'ctas',
            'serviceCenters',
            'evShowrooms',
            'serviceCenterCities',
            'showroomCities',
            'selectedServiceCity',
            'selectedShowroomCity',
            'faqs',
            'meta',
            'locale',
            'marketplaceLinks',
            'crossCtas',
            'legalLinks'
        ));
    }
}
