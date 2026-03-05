<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-slate-800">Detail CTA</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <dl class="grid gap-4 md:grid-cols-2">
                    <div>
                        <dt class="text-xs uppercase tracking-wide text-slate-500">Campaign</dt>
                        <dd class="mt-1 text-sm text-slate-900">{{ $cta->campaign_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-wide text-slate-500">Page Key</dt>
                        <dd class="mt-1 text-sm text-slate-900">{{ $cta->page_key }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-wide text-slate-500">Button ID</dt>
                        <dd class="mt-1 text-sm text-slate-900">{{ $cta->button_text['id'] ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-wide text-slate-500">Destination</dt>
                        <dd class="mt-1 text-sm text-slate-900">{{ $cta->destination_url }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</x-app-layout>
