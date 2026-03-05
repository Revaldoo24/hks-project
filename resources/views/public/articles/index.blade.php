<x-layouts.public :meta="$meta" :locale="$locale">
    <x-public.section-title :title="__('site.articles')" />

    <div class="grid gap-5 md:grid-cols-3">
        @forelse ($articles as $article)
            <article class="rounded-2xl border border-slate-200 bg-white p-5">
                <h2 class="text-lg font-semibold text-slate-900">{{ \App\Support\Translatable::text($article->title, $locale) }}</h2>
                <p class="mt-2 text-sm text-slate-600">{{ \App\Support\Translatable::text($article->excerpt, $locale) }}</p>
                <a href="{{ route('public.articles.show', ['locale' => $locale, 'article' => $article->slug]) }}" class="mt-4 inline-flex text-sm font-semibold text-slate-700 hover:text-slate-900">
                    {{ __('site.read_more') }}
                </a>
            </article>
        @empty
            <p class="text-sm text-slate-500">{{ __('site.no_data') }}</p>
        @endforelse
    </div>

    <div class="mt-8">{{ $articles->links() }}</div>
</x-layouts.public>
