<x-layouts.public :meta="$meta" :locale="$locale">
    <div class="space-y-16 md:space-y-24">
        <x-public.hero :hero="$hero" :locale="$locale" :stats="$metrics" />

        <section id="highlight" data-reveal>
            <x-public.section-title :title="__('site.highlight_title')" :subtitle="__('site.highlight_subtitle')" />
            <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-4">
                @foreach ($coreValues as $value)
                    <article class="holding-value-card">
                        <span class="holding-value-icon">{{ $value['icon'] }}</span>
                        <h3 class="font-display mt-5 text-lg font-semibold text-slate-900">{{ $value['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $value['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </section>

        <section id="about" class="holding-panel grid gap-8 p-6 md:p-8 lg:grid-cols-[1.3fr_0.7fr] lg:items-end" data-reveal>
            <div>
                <x-public.section-title :title="__('site.story_title')" :subtitle="__('site.story_subtitle')" />
                <p class="max-w-3xl text-sm leading-relaxed text-slate-600 md:text-base">{{ __('site.story_paragraph_one') }}</p>
                <p class="mt-4 max-w-3xl text-sm leading-relaxed text-slate-600 md:text-base">{{ __('site.story_paragraph_two') }}</p>
            </div>

            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-1">
                @foreach ($metrics as $metric)
                    <article class="holding-metric-card">
                        <p class="text-xs uppercase tracking-[0.16em] text-slate-500">{{ $metric['label'] }}</p>
                        <p class="font-display mt-2 text-3xl font-semibold text-slate-900">{{ $metric['value'] }}</p>
                    </article>
                @endforeach
            </div>
        </section>

        <section id="brands" data-reveal>
            <x-public.section-title :title="__('site.brand_ecosystem_title')" :subtitle="__('site.brand_ecosystem_subtitle')" />
            <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($ecosystemCards as $brand)
                    <a href="{{ $brand['url'] }}" class="holding-ecosystem-card">
                        <span class="holding-card__line"></span>
                        <h3 class="font-display text-lg font-semibold text-slate-900">{{ $brand['name'] }}</h3>
                        <p class="mt-2 text-sm font-medium text-rose-700">{{ $brand['tagline'] }}</p>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $brand['profile'] }}</p>
                        <span class="holding-link mt-5 inline-flex">{{ __('site.visit_brand') }}</span>
                    </a>
                @empty
                    <p class="text-sm text-slate-500">{{ __('site.no_data') }}</p>
                @endforelse
            </div>

            @if (count($subholdingCtas) > 0)
                <div class="holding-panel mt-6 p-6">
                    <h3 class="font-display text-lg font-semibold text-slate-900">{{ __('site.cta_explore_subholdings') }}</h3>
                    <div class="mt-4 flex flex-wrap gap-3">
                        @foreach ($subholdingCtas as $item)
                            <a href="{{ $item['url'] }}" class="holding-btn-primary">{{ $item['label'] }}</a>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>

        <section id="innovation">
            <x-public.section-title :title="__('site.innovation_title')" :subtitle="__('site.innovation_subtitle')" />

            <div class="space-y-5">
                @forelse ($innovationStories as $story)
                    <article @class([
                        'holding-story',
                        'holding-story--reverse' => $story['is_reversed'],
                    ]) data-reveal>
                        <div class="holding-story__media">
                            @if ($story['image_path'])
                                <img src="{{ asset('storage/'.$story['image_path']) }}" alt="{{ $story['title'] }}" class="h-full w-full object-cover">
                            @else
                                <div class="holding-story__placeholder"></div>
                            @endif
                        </div>

                        <div class="holding-story__content">
                            <span class="holding-story__label">{{ $story['label'] }}</span>
                            <h3 class="font-display mt-3 text-2xl font-semibold text-slate-900">{{ $story['title'] }}</h3>
                            <p class="mt-3 text-sm leading-relaxed text-slate-600 md:text-base">{{ $story['description'] }}</p>
                            @if ($story['cta_url'])
                                <a href="{{ $story['cta_url'] }}" target="_blank" rel="noopener noreferrer" class="holding-link mt-5 inline-flex">
                                    {{ __('site.product_detail') }}
                                </a>
                            @endif
                        </div>
                    </article>
                @empty
                    <article class="holding-panel p-8" data-reveal>
                        <h3 class="font-display text-xl font-semibold text-slate-900">{{ __('site.innovation_fallback_title') }}</h3>
                        <p class="mt-3 text-sm text-slate-600 md:text-base">{{ __('site.innovation_fallback_text') }}</p>
                    </article>
                @endforelse
            </div>
        </section>

        <section id="impact" data-reveal>
            <x-public.section-title :title="__('site.impact_title')" :subtitle="__('site.impact_subtitle')" />

            <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-4">
                @foreach ($impactPillars as $pillar)
                    <article class="holding-impact-card">
                        <span class="holding-value-icon">{{ $pillar['icon'] }}</span>
                        <h3 class="font-display mt-5 text-lg font-semibold text-slate-900">{{ $pillar['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $pillar['description'] }}</p>
                    </article>
                @endforeach
            </div>

            <div class="holding-impact-stats mt-6">
                @foreach ($impactStats as $stat)
                    <article class="holding-impact-stat">
                        <p class="font-display text-3xl font-semibold text-slate-900">{{ $stat['value'] }}</p>
                        <p class="mt-1 text-xs uppercase tracking-[0.14em] text-slate-500">{{ $stat['label'] }}</p>
                    </article>
                @endforeach
            </div>
        </section>

        <section id="careers" class="holding-career-panel" data-reveal>
            <div class="grid gap-8 lg:grid-cols-[0.9fr_1.1fr]">
                <div>
                    <x-public.section-title :title="__('site.career_title')" :subtitle="__('site.career_subtitle')" />
                    <p class="text-sm leading-relaxed text-slate-600 md:text-base">{{ __('site.career_intro') }}</p>

                    <div class="mt-5 space-y-3">
                        @foreach ($careerHighlights as $highlight)
                            <article class="holding-career-highlight">
                                <h3 class="font-display text-base font-semibold text-slate-900">{{ $highlight['title'] }}</h3>
                                <p class="mt-1 text-sm text-slate-600">{{ $highlight['description'] }}</p>
                            </article>
                        @endforeach
                    </div>

                    <a href="{{ route('public.careers.index', ['locale' => $locale]) }}" class="holding-btn-primary mt-6">
                        {{ __('site.view_positions') }}
                    </a>
                </div>

                <div>
                    <h3 class="font-display text-xl font-semibold text-slate-900">{{ __('site.career_listings_title') }}</h3>
                    <div class="mt-4 grid gap-4">
                        @forelse ($jobCards as $job)
                            <article class="holding-card">
                                <h4 class="font-display text-base font-semibold text-slate-900">{{ $job['title'] }}</h4>
                                <p class="mt-1 text-sm text-slate-500">{{ $job['location'] }} &middot; {{ $job['employment_type'] }}</p>
                                <a href="{{ $job['url'] }}" class="holding-link mt-4 inline-flex">{{ __('site.job_detail') }}</a>
                            </article>
                        @empty
                            <p class="text-sm text-slate-500">{{ __('site.no_data') }}</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </section>

        @if ($homeCta)
            <section class="holding-cta" data-reveal>
                <div class="holding-cta__pattern"></div>
                <h3 class="font-display relative z-10 max-w-3xl text-2xl font-semibold text-white md:text-3xl">
                    {{ $homeCta['title'] }}
                </h3>
                <a
                    href="{{ $homeCta['destination_url'] }}"
                    class="holding-btn-primary relative z-10 mt-6"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    {{ $homeCta['button_text'] }}
                </a>
            </section>
        @endif

        <section id="news" data-reveal>
            <x-public.section-title :title="__('site.news_title')" :subtitle="__('site.news_subtitle')">
                <a class="holding-link" href="{{ route('public.articles.index', ['locale' => $locale]) }}">{{ __('site.view_all') }}</a>
            </x-public.section-title>

            <div class="grid gap-5 md:grid-cols-3">
                @forelse ($newsItems as $news)
                    <article class="holding-news-card">
                        <p class="text-xs uppercase tracking-[0.16em] text-rose-700">{{ __('site.news_category') }}</p>
                        <h3 class="font-display mt-3 text-lg font-semibold text-slate-900">{{ $news['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $news['excerpt'] }}</p>
                        <p class="mt-4 text-xs font-medium text-slate-500">{{ $news['date'] }}</p>
                        <a href="{{ $news['url'] }}" class="holding-link mt-4 inline-flex">{{ __('site.article_detail') }}</a>
                    </article>
                @empty
                    <p class="text-sm text-slate-500">{{ __('site.no_data') }}</p>
                @endforelse
            </div>
        </section>
    </div>
</x-layouts.public>
