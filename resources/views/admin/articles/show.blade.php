<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-slate-800">Detail Artikel</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <h3 class="text-2xl font-semibold text-slate-900">{{ $article->title['id'] ?? '-' }}</h3>
                <p class="mt-1 text-sm text-slate-500">{{ $article->slug }} · {{ strtoupper($article->status) }}</p>
                <div class="mt-4 whitespace-pre-line text-slate-700">{{ $article->content['id'] ?? '' }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
