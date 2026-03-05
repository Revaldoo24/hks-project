<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-slate-800">Admin Dashboard</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto grid max-w-7xl gap-4 px-4 sm:px-6 lg:grid-cols-4 lg:px-8">
            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                <p class="text-sm text-slate-500">Artikel</p>
                <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $stats['articles'] }}</p>
            </div>
            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                <p class="text-sm text-slate-500">Pelamar</p>
                <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $stats['applicants'] }}</p>
            </div>
            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                <p class="text-sm text-slate-500">Subholding</p>
                <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $stats['subholdings'] }}</p>
            </div>
            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                <p class="text-sm text-slate-500">Lowongan</p>
                <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $stats['jobs'] }}</p>
            </div>
        </div>
    </div>
</x-app-layout>
