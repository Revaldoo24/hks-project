<x-layouts.public :meta="$meta" :locale="$locale">
    <article class="rounded-3xl border border-slate-200 bg-white p-8">
        <h1 class="text-3xl font-semibold text-slate-900">{{ \App\Support\Translatable::text($article->title, $locale) }}</h1>
        <p class="mt-2 text-sm text-slate-500">{{ optional($article->published_at)->format('d M Y') }}</p>
        <div class="mt-6 whitespace-pre-line leading-relaxed text-slate-700">
            {{ \App\Support\Translatable::text($article->content, $locale) }}
        </div>
    </article>

    <section class="mt-10">
        <x-public.section-title :title="__('site.articles')" />
        <div class="grid gap-4 md:grid-cols-2">
            @foreach ($recentArticles as $item)
                <a href="{{ route('public.articles.show', ['locale' => $locale, 'article' => $item->slug]) }}" class="rounded-2xl border border-slate-200 bg-white p-4 hover:border-slate-300">
                    <h2 class="font-semibold text-slate-900">{{ \App\Support\Translatable::text($item->title, $locale) }}</h2>
                    <p class="mt-1 text-sm text-slate-600">{{ \App\Support\Translatable::text($item->excerpt, $locale) }}</p>
                </a>
            @endforeach
        </div>
    </section>
</x-layouts.public>
