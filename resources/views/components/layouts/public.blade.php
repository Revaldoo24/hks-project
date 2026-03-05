@props([
    'meta' => [],
    'locale' => app()->getLocale(),
])

<!DOCTYPE html>
<html lang="{{ $locale }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <x-seo :meta="$meta" :locale="$locale" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="holding-theme text-slate-800 antialiased" x-data="holdingNav()">
    <header class="holding-header" :class="{ 'holding-header--scrolled': scrolled || menuOpen }">
        <div class="holding-header__shell mx-auto flex max-w-6xl items-center justify-between gap-4 px-6 py-4">
            <a href="{{ route('public.home', ['locale' => $locale]) }}" class="font-display text-lg font-semibold tracking-wide text-slate-900">
                Aurora Beauty Group
            </a>

            <nav class="hidden items-center gap-6 text-sm text-slate-600 lg:flex">
                <a href="{{ route('public.home', ['locale' => $locale]) }}" class="holding-nav-link">{{ __('site.home') }}</a>
                <a href="{{ route('public.home', ['locale' => $locale]) }}#about" class="holding-nav-link">{{ __('site.nav_about') }}</a>

                <div class="holding-dropdown">
                    <button type="button" class="holding-nav-link holding-nav-link--button">
                        {{ __('site.nav_brands') }}
                    </button>
                    <div class="holding-dropdown__menu">
                        <a href="{{ route('public.home', ['locale' => $locale]) }}#brands" class="holding-dropdown__link">{{ __('site.nav_brands') }}</a>
                        <a href="{{ route('public.home', ['locale' => $locale]) }}#innovation" class="holding-dropdown__link">{{ __('site.nav_innovation') }}</a>
                    </div>
                </div>

                <a href="{{ route('public.home', ['locale' => $locale]) }}#impact" class="holding-nav-link">{{ __('site.nav_impact') }}</a>
                <a href="{{ route('public.careers.index', ['locale' => $locale]) }}" class="holding-nav-link">{{ __('site.careers') }}</a>
                <a href="{{ route('public.articles.index', ['locale' => $locale]) }}" class="holding-nav-link">{{ __('site.articles') }}</a>
                <a href="{{ route('public.home', ['locale' => $locale]) }}#contact" class="holding-nav-link">{{ __('site.nav_contact') }}</a>
            </nav>

            <div class="hidden items-center gap-3 lg:flex">
                <div class="flex items-center gap-2">
                    <a
                        href="{{ \App\Support\LocaleSwitcher::urlFor('id') }}"
                        @class([
                            'holding-lang',
                            'holding-lang--active' => $locale === 'id',
                        ])
                    >
                        ID
                    </a>
                    <a
                        href="{{ \App\Support\LocaleSwitcher::urlFor('en') }}"
                        @class([
                            'holding-lang',
                            'holding-lang--active' => $locale === 'en',
                        ])
                    >
                        EN
                    </a>
                </div>

                <a href="{{ route('public.careers.index', ['locale' => $locale]) }}" class="holding-btn-primary">
                    {{ __('site.join_us') }}
                </a>
            </div>

            <button
                type="button"
                class="holding-menu-toggle lg:hidden"
                @click="toggleMenu"
                :aria-expanded="menuOpen.toString()"
                aria-controls="mobile-menu"
            >
                <span class="sr-only">{{ __('site.menu') }}</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16M4 12h16M4 17h16" />
                </svg>
            </button>
        </div>

        <div
            id="mobile-menu"
            x-cloak
            x-show="menuOpen"
            x-transition.opacity
            class="holding-mobile-nav lg:hidden"
        >
            <div class="mx-auto max-w-6xl space-y-1 px-6 pb-6">
                <a @click="menuOpen = false" href="{{ route('public.home', ['locale' => $locale]) }}" class="holding-mobile-link">{{ __('site.home') }}</a>
                <a @click="menuOpen = false" href="{{ route('public.home', ['locale' => $locale]) }}#about" class="holding-mobile-link">{{ __('site.nav_about') }}</a>
                <a @click="menuOpen = false" href="{{ route('public.home', ['locale' => $locale]) }}#brands" class="holding-mobile-link">{{ __('site.nav_brands') }}</a>
                <a @click="menuOpen = false" href="{{ route('public.home', ['locale' => $locale]) }}#innovation" class="holding-mobile-link">{{ __('site.nav_innovation') }}</a>
                <a @click="menuOpen = false" href="{{ route('public.home', ['locale' => $locale]) }}#impact" class="holding-mobile-link">{{ __('site.nav_impact') }}</a>
                <a @click="menuOpen = false" href="{{ route('public.careers.index', ['locale' => $locale]) }}" class="holding-mobile-link">{{ __('site.careers') }}</a>
                <a @click="menuOpen = false" href="{{ route('public.articles.index', ['locale' => $locale]) }}" class="holding-mobile-link">{{ __('site.articles') }}</a>
                <a @click="menuOpen = false" href="{{ route('public.home', ['locale' => $locale]) }}#contact" class="holding-mobile-link">{{ __('site.nav_contact') }}</a>

                <div class="mt-4 flex items-center justify-between gap-4 border-t border-rose-100 pt-4">
                    <div class="flex items-center gap-2">
                        <a
                            href="{{ \App\Support\LocaleSwitcher::urlFor('id') }}"
                            @class([
                                'holding-lang',
                                'holding-lang--active' => $locale === 'id',
                            ])
                        >
                            ID
                        </a>
                        <a
                            href="{{ \App\Support\LocaleSwitcher::urlFor('en') }}"
                            @class([
                                'holding-lang',
                                'holding-lang--active' => $locale === 'en',
                            ])
                        >
                            EN
                        </a>
                    </div>

                    <a href="{{ route('public.careers.index', ['locale' => $locale]) }}" class="holding-btn-primary">
                        {{ __('site.join_us') }}
                    </a>
                </div>
            </div>
        </div>
    </header>

    <main class="holding-main mx-auto max-w-6xl px-6 pb-16 pt-28 md:pt-32">
        {{ $slot }}
    </main>

    <footer id="contact" class="holding-footer mt-12">
        <div class="mx-auto max-w-6xl px-6 py-12">
            <div class="grid gap-10 border-b border-rose-100 pb-10 md:grid-cols-3">
                <div>
                    <h2 class="font-display text-lg font-semibold text-slate-900">Aurora Beauty Group</h2>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ __('site.about_text') }}</p>
                </div>

                <div>
                    <h3 class="text-sm font-semibold uppercase tracking-[0.16em] text-slate-500">{{ __('site.footer_company') }}</h3>
                    <div class="mt-4 flex flex-col gap-2 text-sm">
                        <a href="{{ route('public.home', ['locale' => $locale]) }}#about" class="holding-footer-link">{{ __('site.footer_about') }}</a>
                        <a href="{{ route('public.home', ['locale' => $locale]) }}#brands" class="holding-footer-link">{{ __('site.footer_brands') }}</a>
                        <a href="{{ route('public.careers.index', ['locale' => $locale]) }}" class="holding-footer-link">{{ __('site.footer_careers') }}</a>
                        <a href="{{ route('public.articles.index', ['locale' => $locale]) }}" class="holding-footer-link">{{ __('site.footer_news') }}</a>
                        <a href="{{ route('public.legal.privacy', ['locale' => $locale]) }}" class="holding-footer-link">{{ __('site.privacy_policy') }}</a>
                        <a href="{{ route('public.legal.terms', ['locale' => $locale]) }}" class="holding-footer-link">{{ __('site.terms_conditions') }}</a>
                    </div>
                </div>

                <div>
                    <h3 class="text-sm font-semibold uppercase tracking-[0.16em] text-slate-500">{{ __('site.footer_contact') }}</h3>
                    <div class="mt-4 space-y-2 text-sm text-slate-600">
                        <p><span class="font-semibold text-slate-700">{{ __('site.footer_email') }}:</span> contact@hksholding.com</p>
                        <p><span class="font-semibold text-slate-700">{{ __('site.footer_phone') }}:</span> +62 21 0000 0000</p>
                        <p><span class="font-semibold text-slate-700">{{ __('site.footer_address') }}:</span> Jakarta, Indonesia</p>
                    </div>

                    <h3 class="mt-6 text-sm font-semibold uppercase tracking-[0.16em] text-slate-500">{{ __('site.footer_social') }}</h3>
                    <div class="mt-3 flex flex-wrap gap-2 text-sm">
                        <a href="#" class="holding-social-link">Instagram</a>
                        <a href="#" class="holding-social-link">LinkedIn</a>
                        <a href="#" class="holding-social-link">YouTube</a>
                    </div>
                </div>
            </div>

            <p class="pt-6 text-sm text-slate-500">
                &copy; {{ date('Y') }} Aurora Beauty Group. {{ __('site.footer_rights') }}
            </p>
        </div>
    </footer>
</body>
</html>
