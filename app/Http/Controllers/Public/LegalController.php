<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\SeoService;
use Illuminate\View\View;

class LegalController extends Controller
{
    public function __construct(private readonly SeoService $seoService)
    {
    }

    public function privacy(string $locale): View
    {
        $meta = $this->seoService->forStaticPage('privacy', $locale);

        return view('public.legal.privacy', compact('meta', 'locale'));
    }

    public function terms(string $locale): View
    {
        $meta = $this->seoService->forStaticPage('terms', $locale);

        return view('public.legal.terms', compact('meta', 'locale'));
    }

    public function sitemap(string $locale): View
    {
        $meta = $this->seoService->forStaticPage('sitemap', $locale);

        return view('public.legal.sitemap', compact('meta', 'locale'));
    }
}
