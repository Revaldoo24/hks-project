@props([
    'hero' => [],
    'locale' => app()->getLocale(),
    'stats' => [],
])

<section id="home" class="holding-hero" data-reveal>
    <div class="holding-hero__aurora"></div>

    @if (!empty($hero['video_url']))
        <video class="holding-hero__media" autoplay muted loop playsinline>
            <source src="{{ $hero['video_url'] }}" type="video/mp4">
        </video>
    @elseif (!empty($hero['image_path']))
        <img
            src="{{ asset('storage/'.$hero['image_path']) }}"
            alt="{{ $hero['title'] ?? 'Hero Banner' }}"
            class="holding-hero__media"
        >
    @endif

    <div class="holding-hero__overlay"></div>

    <div class="relative z-10 grid gap-10 px-6 py-12 md:px-10 md:py-14 lg:grid-cols-[1.2fr_0.8fr] lg:items-end">
        <div>
            <span class="holding-eyebrow">{{ __('site.hero_badge') }}</span>
            <h1 class="font-display mt-5 max-w-3xl text-3xl font-semibold leading-tight text-white md:text-5xl lg:text-6xl">
                {{ $hero['title'] ?? config('app.name') }}
            </h1>
            <p class="mt-5 max-w-2xl text-sm leading-relaxed text-slate-100 md:text-base">
                {{ $hero['subtitle'] ?? '' }}
            </p>

            <div class="mt-8 flex flex-wrap gap-3">
                @if (!empty($hero['link_url']))
                    <a
                        href="{{ $hero['link_url'] }}"
                        class="holding-btn-primary"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        {{ __('site.read_more') }}
                    </a>
                @endif

                <a href="{{ route('public.careers.index', ['locale' => $locale]) }}" class="holding-btn-ghost">
                    {{ __('site.hero_secondary_cta') }}
                </a>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-1">
            @foreach ($stats as $index => $stat)
                <article class="holding-hero-stat" data-reveal style="--delay: {{ ($index + 1) * 90 }}ms;">
                    <p class="text-xs uppercase tracking-[0.18em] text-slate-300">{{ $stat['label'] }}</p>
                    <p class="font-display mt-2 text-3xl font-semibold text-white">{{ $stat['value'] }}</p>
                </article>
            @endforeach
        </div>
    </div>

    <a href="#highlight" class="holding-scroll-indicator">
        <span>{{ __('site.hero_scroll') }}</span>
    </a>
</section>
