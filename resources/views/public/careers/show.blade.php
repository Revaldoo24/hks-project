<x-layouts.public :meta="$meta" :locale="$locale">
    <section class="rounded-3xl border border-slate-200 bg-white p-8">
        <h1 class="text-3xl font-semibold text-slate-900">{{ \App\Support\Translatable::text($job->title, $locale) }}</h1>
        <p class="mt-2 text-sm text-slate-500">{{ $job->location }} · {{ $job->employment_type }}</p>

        <div class="mt-6 space-y-6">
            <div>
                <h2 class="text-lg font-semibold text-slate-900">Description</h2>
                <p class="mt-2 whitespace-pre-line text-slate-700">{{ \App\Support\Translatable::text($job->description, $locale) }}</p>
            </div>
            <div>
                <h2 class="text-lg font-semibold text-slate-900">Requirements</h2>
                <p class="mt-2 whitespace-pre-line text-slate-700">{{ \App\Support\Translatable::text($job->requirements, $locale) }}</p>
            </div>
        </div>
    </section>

    <section class="mt-10 rounded-3xl border border-slate-200 bg-white p-8">
        <h2 class="text-2xl font-semibold text-slate-900">{{ __('site.apply_now') }}</h2>

        @if (session('success'))
            <div class="mt-4 rounded-lg bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="mt-4 rounded-lg bg-rose-50 px-4 py-3 text-sm text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('public.careers.apply', ['locale' => $locale, 'job' => $job->slug]) }}" enctype="multipart/form-data" class="mt-6 grid gap-4 md:grid-cols-2">
            @csrf
            <input type="hidden" name="locale" value="{{ $locale }}">
            <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off">

            <div class="md:col-span-2">
                <label class="mb-1 block text-sm font-medium text-slate-700">Full Name</label>
                <input type="text" name="full_name" value="{{ old('full_name') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Phone</label>
                <input type="text" name="phone" value="{{ old('phone') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Domicile</label>
                <input type="text" name="domicile" value="{{ old('domicile') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">CV</label>
                <input type="file" name="cv" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="md:col-span-2">
                <label class="mb-1 block text-sm font-medium text-slate-700">Cover Letter</label>
                <textarea name="cover_letter" rows="4" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('cover_letter') }}</textarea>
            </div>

            <div class="md:col-span-2">
                <button type="submit" class="rounded-full bg-slate-900 px-5 py-2 text-sm font-semibold text-white hover:bg-slate-700">
                    {{ __('site.apply_now') }}
                </button>
            </div>
        </form>
    </section>
</x-layouts.public>
