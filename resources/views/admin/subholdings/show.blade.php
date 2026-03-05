<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-slate-800">Detail Subholding</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <h3 class="text-2xl font-semibold text-slate-900">{{ $subholding->name['id'] ?? '-' }}</h3>
                <p class="mt-1 text-sm text-slate-500">{{ $subholding->slug }}</p>
                <p class="mt-4 whitespace-pre-line text-slate-700">{{ $subholding->profile['id'] ?? '' }}</p>

                <div class="mt-6">
                    <a href="{{ route('admin.subholdings.products.index', $subholding) }}" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white">Kelola Produk</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
