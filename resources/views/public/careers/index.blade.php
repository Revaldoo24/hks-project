<x-layouts.public :meta="$meta" :locale="$locale">
    <x-public.section-title :title="__('site.careers')" />

    <div class="grid gap-5 md:grid-cols-2">
        @forelse ($jobs as $job)
            <article class="rounded-2xl border border-slate-200 bg-white p-5">
                <h2 class="text-lg font-semibold text-slate-900">{{ \App\Support\Translatable::text($job->title, $locale) }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ $job->location }} · {{ $job->employment_type }}</p>
                <p class="mt-3 text-sm text-slate-600">{{ \Illuminate\Support\Str::limit(\App\Support\Translatable::text($job->description, $locale), 120) }}</p>
                <a href="{{ route('public.careers.show', ['locale' => $locale, 'job' => $job->slug]) }}" class="mt-4 inline-flex text-sm font-semibold text-slate-700 hover:text-slate-900">
                    {{ __('site.apply_now') }}
                </a>
            </article>
        @empty
            <p class="text-sm text-slate-500">{{ __('site.no_data') }}</p>
        @endforelse
    </div>

    <div class="mt-8">{{ $jobs->links() }}</div>
</x-layouts.public>
