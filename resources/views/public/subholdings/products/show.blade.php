<x-layouts.public :meta="$meta" :locale="$locale">
    <div class="space-y-10">
        <section class="holding-panel p-6 md:p-8" data-reveal>
            <a href="{{ route('public.subholdings.show', ['locale' => $locale, 'subholding' => $subholding->slug]) }}" class="holding-link inline-flex">
                {{ __('site.back_to_catalog') }}
            </a>

            <div class="mt-5 grid gap-8 lg:grid-cols-[1.05fr_0.95fr]">
                <div>
                    @if ($galleryImages->isNotEmpty())
                        <div class="grid gap-3 md:grid-cols-2">
                            @foreach ($galleryImages as $image)
                                <img src="{{ asset('storage/'.$image) }}" alt="{{ \App\Support\Translatable::text($product->name, $locale) }}" class="h-52 w-full rounded-xl border border-rose-100 object-cover">
                            @endforeach
                        </div>
                    @endif
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-rose-700">{{ $product->category ?? __('site.products') }}</p>
                    <h1 class="font-display mt-2 text-3xl font-semibold text-slate-900">{{ \App\Support\Translatable::text($product->name, $locale) }}</h1>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ \App\Support\Translatable::text($product->description, $locale) }}</p>

                    <div class="mt-5 space-y-2 text-sm text-slate-700">
                        @if ($product->price_label)
                            <p><span class="font-semibold">{{ __('site.product_price') }}:</span> {{ $product->price_label }}</p>
                        @endif
                        @if ($product->warranty_info)
                            <p><span class="font-semibold">{{ __('site.product_warranty') }}:</span> {{ $product->warranty_info }}</p>
                        @endif
                    </div>

                    @if ($product->cta_url)
                        <a href="{{ $product->cta_url }}" target="_blank" rel="noopener noreferrer" class="holding-btn-primary mt-5">
                            {{ __('site.buy_or_learn_more') }}
                        </a>
                    @endif
                </div>
            </div>
        </section>

        <section class="grid gap-5 lg:grid-cols-2" data-reveal>
            <article class="holding-panel p-6">
                <h2 class="font-display text-xl font-semibold text-slate-900">{{ __('site.main_feature_highlights') }}</h2>
                <ul class="mt-4 space-y-2 text-sm text-slate-700">
                    @forelse (($product->feature_highlights ?? []) as $feature)
                        <li class="rounded-lg border border-rose-100 bg-white px-3 py-2">{{ $feature }}</li>
                    @empty
                        <li class="text-slate-500">{{ __('site.no_data') }}</li>
                    @endforelse
                </ul>
            </article>

            <article class="holding-panel p-6">
                <h2 class="font-display text-xl font-semibold text-slate-900">{{ __('site.technical_specification') }}</h2>
                <div class="mt-4 space-y-2 text-sm">
                    @forelse (($product->technical_specs ?? []) as $spec)
                        <div class="rounded-lg border border-rose-100 bg-white px-3 py-2 text-slate-700">{{ $spec }}</div>
                    @empty
                        <p class="text-slate-500">{{ __('site.no_data') }}</p>
                    @endforelse
                </div>
            </article>
        </section>

        <section data-reveal>
            <x-public.section-title :title="__('site.related_products')" />
            <div class="grid gap-4 md:grid-cols-2">
                @forelse ($relatedProducts as $related)
                    <article class="holding-card">
                        <h3 class="font-display text-lg font-semibold text-slate-900">{{ \App\Support\Translatable::text($related->name, $locale) }}</h3>
                        <p class="mt-2 text-sm text-slate-600">{{ \App\Support\Translatable::text($related->summary, $locale) }}</p>
                        <a href="{{ route('public.subholdings.products.show', ['locale' => $locale, 'subholding' => $subholding->slug, 'product' => $related->slug]) }}" class="holding-link mt-4 inline-flex">
                            {{ __('site.view_product_detail') }}
                        </a>
                    </article>
                @empty
                    <p class="text-sm text-slate-500">{{ __('site.no_data') }}</p>
                @endforelse
            </div>
        </section>
    </div>
</x-layouts.public>
