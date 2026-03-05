<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Banner;
use App\Models\Cta;
use App\Models\Job;
use App\Models\Product;
use App\Models\Subholding;
use App\Services\SeoService;
use App\Support\Translatable;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(private readonly SeoService $seoService)
    {
    }

    public function index(): View
    {
        $locale = app()->getLocale();

        $heroBanner = Banner::query()
            ->active()
            ->where('placement', 'holding-hero')
            ->orderBy('sort_order')
            ->first();

        $subholdings = Subholding::query()
            ->active()
            ->orderBy('sort_order')
            ->get();

        $products = Product::query()
            ->active()
            ->with('subholding')
            ->orderBy('sort_order')
            ->limit(6)
            ->get();

        $articles = Article::query()
            ->published()
            ->latest('published_at')
            ->limit(3)
            ->get();

        $jobs = Job::query()
            ->published()
            ->latest('published_at')
            ->limit(4)
            ->get();

        $cta = Cta::query()
            ->active()
            ->where('page_key', 'home')
            ->orderBy('sort_order')
            ->first();

        $subholdingCount = $subholdings->count();
        $productCount = Product::query()->active()->count();
        $articleCount = Article::query()->published()->count();
        $jobCount = Job::query()->published()->count();

        $hero = [
            'title' => Translatable::text($heroBanner?->title, $locale) ?? config('app.name'),
            'subtitle' => Translatable::text($heroBanner?->subtitle, $locale) ?? __('site.about_text'),
            'video_url' => $heroBanner?->video_url,
            'image_path' => $heroBanner?->image_path,
            'link_url' => $heroBanner?->link_url,
        ];

        $metrics = [
            [
                'label' => __('site.metric_subholdings'),
                'value' => (string) $subholdingCount,
            ],
            [
                'label' => __('site.metric_products'),
                'value' => (string) $productCount,
            ],
            [
                'label' => __('site.metric_articles'),
                'value' => (string) $articleCount,
            ],
            [
                'label' => __('site.metric_jobs'),
                'value' => (string) $jobCount,
            ],
        ];

        $coreValues = $this->coreValues();
        $ecosystemCards = $this->ecosystemCards($subholdings, $locale);
        $subholdingCtas = $subholdings
            ->map(fn (Subholding $subholding): array => [
                'label' => __('site.cta_visit_subholding').': '.(Translatable::text($subholding->name, $locale) ?? $subholding->slug),
                'url' => route('public.subholdings.show', [
                    'locale' => $locale,
                    'subholding' => $subholding->slug,
                ]),
            ])
            ->values()
            ->all();
        $innovationStories = $this->innovationStories($products, $locale);
        $impactPillars = $this->impactPillars();

        $impactStats = [
            ['label' => __('site.metric_subholdings'), 'value' => $subholdingCount.'+'],
            ['label' => __('site.metric_products'), 'value' => $productCount.'+'],
            ['label' => __('site.metric_articles'), 'value' => $articleCount.'+'],
            ['label' => __('site.metric_jobs'), 'value' => $jobCount.'+'],
        ];

        $careerHighlights = $this->careerHighlights();
        $jobCards = $this->jobCards($jobs, $locale);
        $newsItems = $this->newsItems($articles, $locale);

        $homeCta = $cta ? [
            'title' => Translatable::text($cta->title, $locale) ?? $cta->campaign_name,
            'button_text' => Translatable::text($cta->button_text, $locale) ?? __('site.read_more'),
            'destination_url' => $cta->destination_url,
        ] : null;

        $meta = $this->seoService->forStaticPage('home', $locale);

        return view('public.home', compact(
            'hero',
            'metrics',
            'coreValues',
            'ecosystemCards',
            'subholdingCtas',
            'innovationStories',
            'impactPillars',
            'impactStats',
            'careerHighlights',
            'jobCards',
            'newsItems',
            'homeCta',
            'meta',
            'locale'
        ));
    }

    /**
     * @return array<int, array{icon: string, title: string, description: string}>
     */
    private function coreValues(): array
    {
        return [
            [
                'icon' => 'IN',
                'title' => __('site.value_innovation_title'),
                'description' => __('site.value_innovation_desc'),
            ],
            [
                'icon' => 'IG',
                'title' => __('site.value_integrity_title'),
                'description' => __('site.value_integrity_desc'),
            ],
            [
                'icon' => 'CL',
                'title' => __('site.value_collaboration_title'),
                'description' => __('site.value_collaboration_desc'),
            ],
            [
                'icon' => 'IM',
                'title' => __('site.value_impact_title'),
                'description' => __('site.value_impact_desc'),
            ],
        ];
    }

    /**
     * @param Collection<int, Subholding> $subholdings
     * @return array<int, array{name: ?string, tagline: ?string, profile: ?string, url: string}>
     */
    private function ecosystemCards(Collection $subholdings, string $locale): array
    {
        return $subholdings
            ->map(function (Subholding $subholding) use ($locale): array {
                return [
                    'name' => Translatable::text($subholding->name, $locale),
                    'tagline' => Translatable::text($subholding->tagline, $locale),
                    'profile' => Str::limit((string) Translatable::text($subholding->profile, $locale), 150),
                    'url' => route('public.subholdings.show', [
                        'locale' => $locale,
                        'subholding' => $subholding->slug,
                    ]),
                ];
            })
            ->values()
            ->all();
    }

    /**
     * @param Collection<int, Product> $products
     * @return array<int, array{title: ?string, label: string, description: ?string, image_path: ?string, cta_url: ?string, is_reversed: bool}>
     */
    private function innovationStories(Collection $products, string $locale): array
    {
        return $products
            ->take(4)
            ->values()
            ->map(function (Product $product, int $index) use ($locale): array {
                $summary = Translatable::text($product->summary, $locale);
                $description = Translatable::text($product->description, $locale);

                return [
                    'title' => Translatable::text($product->name, $locale),
                    'label' => Translatable::text($product->subholding?->name, $locale) ?? __('site.products'),
                    'description' => Str::limit((string) ($summary ?: $description), 190),
                    'image_path' => $product->image_path,
                    'cta_url' => $product->cta_url,
                    'is_reversed' => $index % 2 === 1,
                ];
            })
            ->all();
    }

    /**
     * @return array<int, array{icon: string, title: string, description: string}>
     */
    private function impactPillars(): array
    {
        return [
            [
                'icon' => 'ED',
                'title' => __('site.impact_education_title'),
                'description' => __('site.impact_education_desc'),
            ],
            [
                'icon' => 'WM',
                'title' => __('site.impact_women_title'),
                'description' => __('site.impact_women_desc'),
            ],
            [
                'icon' => 'HL',
                'title' => __('site.impact_health_title'),
                'description' => __('site.impact_health_desc'),
            ],
            [
                'icon' => 'EN',
                'title' => __('site.impact_environment_title'),
                'description' => __('site.impact_environment_desc'),
            ],
        ];
    }

    /**
     * @return array<int, array{title: string, description: string}>
     */
    private function careerHighlights(): array
    {
        return [
            [
                'title' => __('site.career_growth_title'),
                'description' => __('site.career_growth_desc'),
            ],
            [
                'title' => __('site.career_culture_title'),
                'description' => __('site.career_culture_desc'),
            ],
            [
                'title' => __('site.career_learning_title'),
                'description' => __('site.career_learning_desc'),
            ],
        ];
    }

    /**
     * @param Collection<int, Job> $jobs
     * @return array<int, array{title: ?string, location: string, employment_type: string, url: string}>
     */
    private function jobCards(Collection $jobs, string $locale): array
    {
        return $jobs
            ->map(function (Job $job) use ($locale): array {
                return [
                    'title' => Translatable::text($job->title, $locale),
                    'location' => $job->location,
                    'employment_type' => $job->employment_type,
                    'url' => route('public.careers.show', [
                        'locale' => $locale,
                        'job' => $job->slug,
                    ]),
                ];
            })
            ->values()
            ->all();
    }

    /**
     * @param Collection<int, Article> $articles
     * @return array<int, array{title: ?string, excerpt: ?string, date: ?string, url: string}>
     */
    private function newsItems(Collection $articles, string $locale): array
    {
        return $articles
            ->map(function (Article $article) use ($locale): array {
                return [
                    'title' => Translatable::text($article->title, $locale),
                    'excerpt' => Translatable::text($article->excerpt, $locale),
                    'date' => $article->published_at?->translatedFormat('d M Y'),
                    'url' => route('public.articles.show', [
                        'locale' => $locale,
                        'article' => $article->slug,
                    ]),
                ];
            })
            ->values()
            ->all();
    }
}
