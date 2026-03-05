<x-layouts.public :meta="$meta" :locale="$locale">
    <section class="holding-panel p-6 md:p-8">
        <h1 class="font-display text-3xl font-semibold text-slate-900">{{ __('site.terms_conditions') }}</h1>
        <div class="mt-4 space-y-3 text-sm leading-relaxed text-slate-600">
            <p>{{ __('site.terms_conditions_text_1') }}</p>
            <p>{{ __('site.terms_conditions_text_2') }}</p>
            <p>{{ __('site.terms_conditions_text_3') }}</p>
        </div>
    </section>
</x-layouts.public>
