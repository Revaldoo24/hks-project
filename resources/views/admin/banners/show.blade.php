<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-slate-800">Detail Banner</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <dl class="grid gap-4 md:grid-cols-2">
                    <div>
                        <dt class="text-xs uppercase tracking-wide text-slate-500">Placement</dt>
                        <dd class="mt-1 text-sm text-slate-900">{{ $banner->placement }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-wide text-slate-500">Subholding</dt>
                        <dd class="mt-1 text-sm text-slate-900">{{ $banner->subholding?->name['id'] ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-wide text-slate-500">Title ID</dt>
                        <dd class="mt-1 text-sm text-slate-900">{{ $banner->title['id'] ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-wide text-slate-500">Title EN</dt>
                        <dd class="mt-1 text-sm text-slate-900">{{ $banner->title['en'] ?? '-' }}</dd>
                    </div>
                </dl>

                @if ($banner->image_path)
                    <img src="{{ asset('storage/'.$banner->image_path) }}" alt="Banner" class="mt-5 h-56 w-full rounded-xl object-cover">
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
