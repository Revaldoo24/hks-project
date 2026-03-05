<x-layouts.public :meta="$meta" :locale="$locale">
    <div class="space-y-12">
        <section class="holding-panel p-6 md:p-8" data-reveal>
            <div class="grid gap-6 lg:grid-cols-[1.2fr_0.8fr] lg:items-end">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-rose-700">{{ __('site.subholding') }}</p>
                    <h1 class="font-display mt-3 text-3xl font-semibold text-slate-900 md:text-4xl">
                        {{ \App\Support\Translatable::text($subholding->name, $locale) }}
                    </h1>
                    <p class="mt-2 text-sm font-medium text-rose-700">{{ \App\Support\Translatable::text($subholding->tagline, $locale) }}</p>
                    <p class="mt-4 whitespace-pre-line text-sm leading-relaxed text-slate-600 md:text-base">
                        {{ \App\Support\Translatable::text($subholding->profile, $locale) }}
                    </p>
                </div>

                <div class="space-y-3">
                    @foreach ($crossCtas as $cta)
                        <a href="{{ $cta['url'] }}" class="holding-btn-primary w-full justify-center">{{ $cta['label'] }}</a>
                    @endforeach
                </div>
            </div>
        </section>

        @if ($banners->isNotEmpty())
            <section data-reveal>
                <x-public.section-title :title="__('site.promo_section_title')" :subtitle="__('site.promo_section_subtitle')" />
                <div class="grid gap-5 md:grid-cols-2">
                    @foreach ($banners as $banner)
                        <article class="overflow-hidden rounded-2xl border border-rose-100 bg-white shadow-sm">
                            <img src="{{ asset('storage/'.$banner->image_path) }}" alt="{{ \App\Support\Translatable::text($banner->title, $locale) }}" class="h-52 w-full object-cover">
                            <div class="p-5">
                                <h2 class="font-display text-xl font-semibold text-slate-900">{{ \App\Support\Translatable::text($banner->title, $locale) }}</h2>
                                <p class="mt-2 text-sm text-slate-600">{{ \App\Support\Translatable::text($banner->subtitle, $locale) }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        <section id="catalog" data-reveal>
            <x-public.section-title :title="__('site.product_catalog')" :subtitle="__('site.product_catalog_subtitle')" />

            <form method="GET" class="holding-panel grid gap-3 p-4 md:grid-cols-[1fr_220px_160px] md:items-end">
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">{{ __('site.search_product') }}</label>
                    <input
                        type="text"
                        name="q"
                        value="{{ $searchKeyword }}"
                        placeholder="{{ __('site.search_product_placeholder') }}"
                        class="w-full rounded-lg border border-rose-200 px-3 py-2 text-sm"
                    >
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">{{ __('site.product_category') }}</label>
                    <select name="category" class="w-full rounded-lg border border-rose-200 px-3 py-2 text-sm">
                        <option value="">{{ __('site.all_categories') }}</option>
                        @foreach ($productCategories as $category)
                            <option value="{{ $category }}" @selected($selectedCategory === $category)>{{ $category }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="holding-btn-primary justify-center">{{ __('site.search') }}</button>
            </form>

            <div class="mt-6 grid gap-5 md:grid-cols-2">
                @forelse ($products as $product)
                    <article class="holding-card">
                        @if ($product->image_path)
                            <img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ \App\Support\Translatable::text($product->name, $locale) }}" class="h-44 w-full rounded-xl object-cover">
                        @endif

                        <div class="mt-4">
                            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-rose-700">{{ $product->category ?? __('site.products') }}</p>
                            <h3 class="font-display mt-2 text-xl font-semibold text-slate-900">{{ \App\Support\Translatable::text($product->name, $locale) }}</h3>
                            <p class="mt-2 text-sm text-slate-600">{{ \App\Support\Translatable::text($product->summary, $locale) }}</p>

                            <div class="mt-3 grid gap-2 text-sm text-slate-600">
                                @if ($product->price_label)
                                    <p><span class="font-semibold text-slate-800">{{ __('site.product_price') }}:</span> {{ $product->price_label }}</p>
                                @endif
                                @if ($product->warranty_info)
                                    <p><span class="font-semibold text-slate-800">{{ __('site.product_warranty') }}:</span> {{ $product->warranty_info }}</p>
                                @endif
                            </div>

                            <a href="{{ route('public.subholdings.products.show', ['locale' => $locale, 'subholding' => $subholding->slug, 'product' => $product->slug]) }}" class="holding-link mt-4 inline-flex">
                                {{ __('site.view_product_detail') }}
                            </a>
                        </div>
                    </article>
                @empty
                    <p class="text-sm text-slate-500">{{ __('site.no_data') }}</p>
                @endforelse
            </div>

            <div class="mt-6">{{ $products->links() }}</div>
        </section>

        <section id="news" data-reveal>
            <x-public.section-title :title="__('site.news_title')" :subtitle="__('site.subholding_news_subtitle')" />
            <div class="grid gap-5 md:grid-cols-2">
                @forelse ($articles as $article)
                    <article class="holding-card">
                        @if ($article->thumbnail_path)
                            <img src="{{ asset('storage/'.$article->thumbnail_path) }}" alt="{{ \App\Support\Translatable::text($article->title, $locale) }}" class="h-40 w-full rounded-xl object-cover">
                        @endif
                        <h3 class="font-display mt-4 text-lg font-semibold text-slate-900">{{ \App\Support\Translatable::text($article->title, $locale) }}</h3>
                        <p class="mt-2 text-sm text-slate-600">{{ \App\Support\Translatable::text($article->excerpt, $locale) }}</p>
                        <a href="{{ route('public.articles.show', ['locale' => $locale, 'article' => $article->slug]) }}" class="holding-link mt-4 inline-flex">{{ __('site.article_detail') }}</a>
                    </article>
                @empty
                    <p class="text-sm text-slate-500">{{ __('site.no_data') }}</p>
                @endforelse
            </div>
            <div class="mt-6">{{ $articles->links() }}</div>
        </section>

        <section id="registration" class="holding-panel p-6 md:p-8" data-reveal>
            <x-public.section-title :title="__('site.product_registration')" :subtitle="__('site.product_registration_subtitle')" />

            @if (session('registration_success'))
                <div class="rounded-lg bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('registration_success') }}</div>
            @endif
            @if ($errors->any())
                <div class="rounded-lg bg-rose-50 px-4 py-3 text-sm text-rose-700">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('public.subholdings.registrations.store', ['locale' => $locale, 'subholding' => $subholding->slug]) }}" class="mt-6 grid gap-4 md:grid-cols-2">
                @csrf
                <input type="hidden" name="locale" value="{{ $locale }}">
                <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off">

                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">{{ __('site.product_name') }}</label>
                    <select name="product_id" class="w-full rounded-lg border border-rose-200 px-3 py-2 text-sm">
                        <option value="">{{ __('site.select_product_optional') }}</option>
                        @foreach ($productOptions as $option)
                            <option value="{{ $option->id }}" @selected((string) old('product_id') === (string) $option->id)>
                                {{ \App\Support\Translatable::text($option->name, $locale) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">{{ __('site.product_name_optional') }}</label>
                    <input type="text" name="product_name" value="{{ old('product_name') }}" class="w-full rounded-lg border border-rose-200 px-3 py-2 text-sm">
                </div>
                <div class="md:col-span-2">
                    <label class="mb-1 block text-sm font-medium text-slate-700">{{ __('site.serial_number') }}</label>
                    <input type="text" name="serial_number" value="{{ old('serial_number') }}" required class="w-full rounded-lg border border-rose-200 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">{{ __('site.purchase_date') }}</label>
                    <input type="date" name="purchase_date" value="{{ old('purchase_date') }}" required class="w-full rounded-lg border border-rose-200 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">{{ __('site.purchase_store') }}</label>
                    <input type="text" name="purchase_store" value="{{ old('purchase_store') }}" class="w-full rounded-lg border border-rose-200 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">{{ __('site.full_name') }}</label>
                    <input type="text" name="full_name" value="{{ old('full_name') }}" required class="w-full rounded-lg border border-rose-200 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">{{ __('site.email') }}</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-lg border border-rose-200 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">{{ __('site.phone') }}</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" required class="w-full rounded-lg border border-rose-200 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">{{ __('site.city') }}</label>
                    <input type="text" name="city" value="{{ old('city') }}" class="w-full rounded-lg border border-rose-200 px-3 py-2 text-sm">
                </div>
                <div class="md:col-span-2">
                    <label class="mb-1 block text-sm font-medium text-slate-700">{{ __('site.notes') }}</label>
                    <textarea name="notes" rows="3" class="w-full rounded-lg border border-rose-200 px-3 py-2 text-sm">{{ old('notes') }}</textarea>
                </div>
                <div class="md:col-span-2">
                    <button class="holding-btn-primary">{{ __('site.register_product') }}</button>
                </div>
            </form>
        </section>

        <section id="service-centers" data-reveal>
            <x-public.section-title :title="__('site.service_center_title')" :subtitle="__('site.service_center_subtitle')" />

            <form method="GET" class="holding-panel grid gap-3 p-4 md:grid-cols-[1fr_160px] md:items-end">
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">{{ __('site.filter_city') }}</label>
                    <select name="service_city" class="w-full rounded-lg border border-rose-200 px-3 py-2 text-sm">
                        <option value="">{{ __('site.all_cities') }}</option>
                        @foreach ($serviceCenterCities as $city)
                            <option value="{{ $city }}" @selected($selectedServiceCity === $city)>{{ $city }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="holding-btn-primary justify-center">{{ __('site.filter') }}</button>
            </form>

            <div class="mt-5 grid gap-4 md:grid-cols-2">
                @forelse ($serviceCenters as $center)
                    <article class="holding-card">
                        <h3 class="font-display text-lg font-semibold text-slate-900">{{ $center->name }}</h3>
                        <p class="mt-2 text-sm text-slate-600">{{ $center->address }}</p>
                        <p class="mt-2 text-sm text-slate-600">{{ __('site.city') }}: {{ $center->city }}</p>
                        @if ($center->phone)
                            <p class="mt-1 text-sm text-slate-600">{{ __('site.phone') }}: {{ $center->phone }}</p>
                        @endif
                        @if ($center->maps_url)
                            <a href="{{ $center->maps_url }}" target="_blank" rel="noopener noreferrer" class="holding-link mt-3 inline-flex">{{ __('site.open_maps') }}</a>
                        @endif
                    </article>
                @empty
                    <p class="text-sm text-slate-500">{{ __('site.no_data') }}</p>
                @endforelse
            </div>
            <div class="mt-6">{{ $serviceCenters->links() }}</div>
        </section>

        <section id="ev-showroom" data-reveal>
            <x-public.section-title :title="__('site.ev_showroom_title')" :subtitle="__('site.ev_showroom_subtitle')" />

            <form method="GET" class="holding-panel grid gap-3 p-4 md:grid-cols-[1fr_160px] md:items-end">
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">{{ __('site.filter_city') }}</label>
                    <select name="showroom_city" class="w-full rounded-lg border border-rose-200 px-3 py-2 text-sm">
                        <option value="">{{ __('site.all_cities') }}</option>
                        @foreach ($showroomCities as $city)
                            <option value="{{ $city }}" @selected($selectedShowroomCity === $city)>{{ $city }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="holding-btn-primary justify-center">{{ __('site.filter') }}</button>
            </form>

            <div class="mt-5 grid gap-4 md:grid-cols-2">
                @forelse ($evShowrooms as $showroom)
                    <article class="holding-card">
                        <h3 class="font-display text-lg font-semibold text-slate-900">{{ $showroom->name }}</h3>
                        <p class="mt-2 text-sm text-slate-600">{{ $showroom->address }}</p>
                        <p class="mt-2 text-sm text-slate-600">{{ __('site.city') }}: {{ $showroom->city }}</p>
                        @if ($showroom->is_test_ride_available)
                            <p class="mt-1 text-sm font-semibold text-emerald-700">{{ __('site.test_ride_available') }}</p>
                        @endif
                        @if ($showroom->maps_url)
                            <a href="{{ $showroom->maps_url }}" target="_blank" rel="noopener noreferrer" class="holding-link mt-3 inline-flex">{{ __('site.open_maps') }}</a>
                        @endif
                    </article>
                @empty
                    <p class="text-sm text-slate-500">{{ __('site.no_data') }}</p>
                @endforelse
            </div>
            <div class="mt-6">{{ $evShowrooms->links() }}</div>
        </section>

        <section id="faq" class="holding-panel p-6 md:p-8" data-reveal>
            <x-public.section-title :title="__('site.faq_title')" :subtitle="__('site.faq_subtitle')" />
            <div class="space-y-3">
                @forelse ($faqs as $faq)
                    <details class="rounded-xl border border-rose-100 bg-white px-4 py-3">
                        <summary class="cursor-pointer text-sm font-semibold text-slate-800">{{ \App\Support\Translatable::text($faq->question, $locale) }}</summary>
                        <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-slate-600">{{ \App\Support\Translatable::text($faq->answer, $locale) }}</p>
                    </details>
                @empty
                    <p class="text-sm text-slate-500">{{ __('site.no_data') }}</p>
                @endforelse
            </div>
        </section>

        <section id="support" class="holding-panel p-6 md:p-8" data-reveal>
            <x-public.section-title :title="__('site.customer_support_title')" :subtitle="__('site.customer_support_subtitle')" />
            <div class="grid gap-3 text-sm text-slate-700 md:grid-cols-2">
                <p><span class="font-semibold">{{ __('site.email') }}:</span> {{ $subholding->support_email ?? 'support@aurorabeauty.test' }}</p>
                <p><span class="font-semibold">{{ __('site.phone') }}:</span> {{ $subholding->support_phone ?? '+62 21 0000 1234' }}</p>
                <p><span class="font-semibold">WhatsApp:</span> {{ $subholding->whatsapp_url ?? '-' }}</p>
                <p><span class="font-semibold">{{ __('site.address') }}:</span> {{ $subholding->office_address ?? 'Jakarta, Indonesia' }}</p>
            </div>

            <div class="mt-4 flex flex-wrap gap-3">
                @foreach ($marketplaceLinks as $link)
                    <a href="{{ $link['url'] }}" target="_blank" rel="noopener noreferrer" class="holding-btn-primary">{{ $link['label'] }}</a>
                @endforeach
            </div>
        </section>

        <section id="dealer" class="holding-panel p-6 md:p-8" data-reveal>
            <x-public.section-title :title="__('site.dealer_distributor_title')" :subtitle="__('site.dealer_distributor_subtitle')" />

            @if (session('dealer_inquiry_success'))
                <div class="rounded-lg bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('dealer_inquiry_success') }}</div>
            @endif
            @if ($errors->any())
                <div class="rounded-lg bg-rose-50 px-4 py-3 text-sm text-rose-700">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('public.subholdings.dealers.store', ['locale' => $locale, 'subholding' => $subholding->slug]) }}" class="mt-6 grid gap-4 md:grid-cols-2">
                @csrf
                <input type="hidden" name="locale" value="{{ $locale }}">
                <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off">

                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">{{ __('site.company_name') }}</label>
                    <input type="text" name="company_name" value="{{ old('company_name') }}" required class="w-full rounded-lg border border-rose-200 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">{{ __('site.contact_name') }}</label>
                    <input type="text" name="contact_name" value="{{ old('contact_name') }}" required class="w-full rounded-lg border border-rose-200 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">{{ __('site.email') }}</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-lg border border-rose-200 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">{{ __('site.phone') }}</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" required class="w-full rounded-lg border border-rose-200 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">{{ __('site.city') }}</label>
                    <input type="text" name="city" value="{{ old('city') }}" class="w-full rounded-lg border border-rose-200 px-3 py-2 text-sm">
                </div>
                <div class="md:col-span-2">
                    <label class="mb-1 block text-sm font-medium text-slate-700">{{ __('site.message') }}</label>
                    <textarea name="message" rows="3" class="w-full rounded-lg border border-rose-200 px-3 py-2 text-sm">{{ old('message') }}</textarea>
                </div>

                <div class="md:col-span-2">
                    <button class="holding-btn-primary">{{ __('site.send_dealer_inquiry') }}</button>
                </div>
            </form>
        </section>

        <section id="career" class="holding-panel p-6 md:p-8" data-reveal>
            <x-public.section-title :title="__('site.subholding_career_title')" :subtitle="__('site.subholding_career_subtitle')" />
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('public.careers.index', ['locale' => $locale]) }}" class="holding-btn-primary">{{ __('site.view_positions') }}</a>
                <a href="{{ route('public.home', ['locale' => $locale]) }}#careers" class="holding-btn-primary">{{ __('site.cta_back_holding') }}</a>
            </div>
        </section>

        <section id="legal" class="holding-panel p-6 md:p-8" data-reveal>
            <x-public.section-title :title="__('site.legal_information')" :subtitle="__('site.legal_information_subtitle')" />
            <div class="flex flex-wrap gap-3">
                @foreach ($legalLinks as $legalLink)
                    <a href="{{ $legalLink['url'] }}" class="holding-btn-primary">{{ $legalLink['label'] }}</a>
                @endforeach
            </div>
        </section>

        @if ($ctas->isNotEmpty())
            <section class="holding-cta" data-reveal>
                <div class="holding-cta__pattern"></div>
                <h3 class="font-display relative z-10 text-2xl font-semibold text-white md:text-3xl">
                    {{ \App\Support\Translatable::text($ctas->first()->title, $locale) }}
                </h3>
                <div class="relative z-10 mt-5 flex flex-wrap gap-3">
                    @foreach ($ctas as $cta)
                        <a href="{{ $cta->destination_url }}" target="_blank" rel="noopener noreferrer" class="holding-btn-primary">
                            {{ \App\Support\Translatable::text($cta->button_text, $locale) }}
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-layouts.public>
