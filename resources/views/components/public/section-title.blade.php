@props([
    'title',
    'subtitle' => null,
])

<div class="mb-8 flex items-end justify-between gap-4">
    <div>
        <h2 class="font-display text-2xl font-semibold text-slate-900 md:text-3xl">{{ $title }}</h2>
        @if ($subtitle)
            <p class="mt-2 max-w-2xl text-sm text-slate-600 md:text-base">{{ $subtitle }}</p>
        @endif
    </div>
    {{ $slot }}
</div>
