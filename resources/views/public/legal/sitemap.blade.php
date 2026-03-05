<x-layouts.public :meta="$meta" :locale="$locale">
    <section class="holding-panel p-6 md:p-8">
        <h1 class="font-display text-3xl font-semibold text-slate-900">{{ __('site.sitemap') }}</h1>
        <div class="mt-6 grid gap-3 text-sm md:grid-cols-2">
            <a href="{{ route('public.home', ['locale' => $locale]) }}" class="holding-link">{{ __('site.home') }}</a>
            <a href="{{ route('public.articles.index', ['locale' => $locale]) }}" class="holding-link">{{ __('site.articles') }}</a>
            <a href="{{ route('public.careers.index', ['locale' => $locale]) }}" class="holding-link">{{ __('site.careers') }}</a>
            <a href="{{ route('public.legal.privacy', ['locale' => $locale]) }}" class="holding-link">{{ __('site.privacy_policy') }}</a>
            <a href="{{ route('public.legal.terms', ['locale' => $locale]) }}" class="holding-link">{{ __('site.terms_conditions') }}</a>
        </div>
    </section>
</x-layouts.public>
