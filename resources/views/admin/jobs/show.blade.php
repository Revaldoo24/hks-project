<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-slate-800">Detail Lowongan</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <h3 class="text-2xl font-semibold text-slate-900">{{ $job->title['id'] ?? '-' }}</h3>
                <p class="mt-1 text-sm text-slate-500">{{ $job->location }} · {{ $job->employment_type }} · {{ strtoupper($job->status) }}</p>
                <div class="mt-4 whitespace-pre-line text-slate-700">{{ $job->description['id'] ?? '' }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
