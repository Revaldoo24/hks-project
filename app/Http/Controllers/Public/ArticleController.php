<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Services\SeoService;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function __construct(private readonly SeoService $seoService)
    {
    }

    public function index(string $locale): View
    {
        $articles = Article::query()
            ->published()
            ->latest('published_at')
            ->paginate(9);

        $meta = $this->seoService->forStaticPage('articles', $locale);

        return view('public.articles.index', compact('articles', 'meta', 'locale'));
    }

    public function show(string $locale, Article $article): View
    {
        abort_unless($article->status === 'published', 404);

        $recentArticles = Article::query()
            ->published()
            ->whereKeyNot($article->id)
            ->latest('published_at')
            ->limit(4)
            ->get();

        $meta = $this->seoService->forDynamic(
            $article->meta_title,
            $article->meta_description,
            $article->title,
            $article->excerpt,
            $locale
        );

        return view('public.articles.show', compact('article', 'recentArticles', 'meta', 'locale'));
    }
}
